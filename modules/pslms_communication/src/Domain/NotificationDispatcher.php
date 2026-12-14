<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain;
use Pslms\Communication\Domain\Port\CommunicationRepositoryInterface;
use Pslms\Communication\Domain\Port\EmailSenderInterface;
use Pslms\Communication\Domain\Port\ExternalMessageSenderInterface;
use Pslms\Communication\Domain\Port\WhatsAppSenderInterface;
final class NotificationDispatcher {
    public function __construct(
        private readonly CommunicationRepositoryInterface $repository,
        private readonly EmailSenderInterface $emailSender,
        private readonly WhatsAppSenderInterface $whatsAppSender,
        private readonly ?ExternalMessageSenderInterface $externalSender=null,
        private readonly int $maxAttempts=3,
    ) {}
    /** @return array{sent:int,failed:int,skipped:int} */
    public function dispatch(int $shopId,int $limit=100): array {
        $result=['sent'=>0,'failed'=>0,'skipped'=>0];
        foreach ($this->repository->due($shopId,$limit) as $notification) {
            try {
                $contact=$this->repository->customerContact($shopId,$notification->customerId);
                if ($contact===null) { throw new \DomainException('Customer contact not found.'); }
                match($notification->channel) {
                    'email'=>$this->emailSender->send($shopId,$contact['email'],$contact['name'],$notification->subject,$notification->body),
                    'whatsapp'=>$this->sendWhatsApp($shopId,$contact['phone'],$notification->body),
                    'internal'=>$this->repository->saveInternalMessage($shopId,$notification->customerId,$notification->subject,$notification->body),
                    'sms','matrix','customlink','push','popup'=>$this->sendExternal($notification->channel,$shopId,$contact,$notification->subject,$notification->body),
                    default=>throw new \DomainException('Unknown channel.'),
                };
                $this->repository->markSent($shopId,$notification->id??0);
                $result['sent']++;
            } catch (\Throwable $e) {
                if ($notification->attempts+1>=$this->maxAttempts) {
                    $this->repository->markSkipped($shopId,$notification->id??0,$e->getMessage());
                    $result['skipped']++;
                } else {
                    $this->repository->markFailed($shopId,$notification->id??0,$e->getMessage());
                    $result['failed']++;
                }
            }
        }
        return $result;
    }
    private function sendExternal(string $channel,int $shopId,array $contact,string $subject,string $body): void {
        if ($this->externalSender===null||!$this->externalSender->isConfigured($channel)) {
            throw new \DomainException('External message channel is not configured: '.$channel);
        }
        $destination=$channel==='sms'?$contact['phone']:$contact['email'];
        if (trim($destination)==='') { throw new \DomainException('Customer destination is missing for channel: '.$channel); }
        $this->externalSender->send($channel,$shopId,$destination,$subject,$body);
    }
    private function sendWhatsApp(int $shopId,string $phone,string $body): void {
        if (!$this->whatsAppSender->isConfigured($shopId)) { throw new \DomainException('WhatsApp bridge is not configured.'); }
        if (trim($phone)==='') { throw new \DomainException('Customer phone is missing.'); }
        $this->whatsAppSender->send($shopId,$phone,$body);
    }
}
