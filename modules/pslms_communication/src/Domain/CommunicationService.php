<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain;
use Pslms\Communication\Domain\Port\AuditLoggerInterface;
use Pslms\Communication\Domain\Port\CommunicationRepositoryInterface;
final class CommunicationService {
    public function __construct(
        private readonly CommunicationRepositoryInterface $repository,
        private readonly TemplateRenderer $renderer,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /**
     * Enfileira nos canais pedidos. Aviso nao essencial respeita preferencia do aluno.
     * @param string[] $channels
     * @param array<string,mixed> $variables
     * @return int[] ids enfileirados
     */
    public function notify(int $shopId,int $customerId,string $eventName,array $variables,array $channels=['email','internal'],?string $dedupeBase=null): array {
        $ids=[];
        foreach ($channels as $channel) {
            $template=$this->repository->findTemplate($shopId,$eventName,$channel) ?? $this->renderer->defaultTemplate($eventName,$channel);
            if ($template===null) { continue; }
            if (!$template->essential && !$this->repository->preference($shopId,$customerId,$channel)) { continue; }
            $subject=$this->renderer->render($template->subject,$variables);
            $body=$this->renderer->render($template->body,$variables);
            $dedupe=hash('sha256',($dedupeBase ?? $eventName.':'.$customerId.':'.json_encode($variables)).':'.$channel);
            $id=$this->repository->enqueue(new Notification($shopId,$customerId,$eventName,$channel,$subject,$body,$dedupe,'pending',0,null,$variables));
            if ($id!==null) { $ids[]=$id; }
        }
        if ($ids!==[]) { $this->audit->log($shopId,'system',null,'communication.enqueued','notification',null,['event'=>$eventName,'customer_id'=>$customerId,'ids'=>$ids]); }
        return $ids;
    }
}
