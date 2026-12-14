<?php
declare(strict_types=1);
namespace Pslms\Communication\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Communication\Domain\CommunicationService;
use Pslms\Communication\Domain\Notification;
use Pslms\Communication\Domain\NotificationDispatcher;
use Pslms\Communication\Domain\NotificationTemplate;
use Pslms\Communication\Domain\Port\AuditLoggerInterface;
use Pslms\Communication\Domain\Port\CommunicationRepositoryInterface;
use Pslms\Communication\Domain\Port\EmailSenderInterface;
use Pslms\Communication\Domain\Port\WhatsAppSenderInterface;
use Pslms\Communication\Domain\TemplateRenderer;
final class CommunicationServiceTest extends TestCase {
    public function testNotifyRespectsPreferenceAndDedupeAndDispatch(): void {
        $repo=new class implements CommunicationRepositoryInterface {
            public array $queue=[]; public array $prefs=[]; public array $internal=[]; public array $sent=[];
            public function saveTemplate(NotificationTemplate $t): int { return 1; }
            public function findTemplate(int $s,string $e,string $c): ?NotificationTemplate { return null; }
            public function templates(int $s): array { return []; }
            public function enqueue(Notification $n): ?int {
                foreach($this->queue as $existing){if($existing->dedupeKey===$n->dedupeKey){return null;}}
                $id=count($this->queue)+1;
                $this->queue[]=new Notification($n->shopId,$n->customerId,$n->eventName,$n->channel,$n->subject,$n->body,$n->dedupeKey,$n->status,$n->attempts,$n->scheduledAt,$n->payload,$id);
                return $id;
            }
            public function due(int $s,int $limit=100): array { return array_values(array_filter($this->queue,fn($n)=>in_array($n->status,['pending','failed'],true))); }
            public function markSent(int $s,int $id): void { foreach($this->queue as $n){if($n->id===$id){$n->status='sent';}} }
            public function markFailed(int $s,int $id,string $e): void { foreach($this->queue as $n){if($n->id===$id){$n->status='failed';$n->attempts++;}} }
            public function markSkipped(int $s,int $id,string $r): void { foreach($this->queue as $n){if($n->id===$id){$n->status='skipped';}} }
            public function recent(int $s,int $limit=100): array { return $this->queue; }
            public function preference(int $s,int $c,string $channel): bool { return $this->prefs[$channel]??true; }
            public function savePreference(int $s,int $c,string $channel,bool $enabled): void { $this->prefs[$channel]=$enabled; }
            public function saveInternalMessage(int $s,int $c,string $subject,string $body): int { $this->internal[]=['subject'=>$subject,'body'=>$body]; return count($this->internal); }
            public function internalMessages(int $s,int $c): array { return []; }
            public function markInternalRead(int $s,int $c,int $id): void {}
            public function customerContact(int $s,int $c): ?array { return ['email'=>'aluno@example.com','name'=>'Aluno','phone'=>'5511999999999']; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new CommunicationService($repo,new TemplateRenderer(),$audit);
        $repo->savePreference(1,10,'email',false);
        $ids=$service->notify(1,10,'GradePosted',['customer_name'=>'Ana','course_title'=>'PHP','grade'=>9],['email','internal'],'grade-1');
        self::assertCount(1,$ids);
        self::assertSame([],$service->notify(1,10,'GradePosted',['customer_name'=>'Ana','course_title'=>'PHP','grade'=>9],['internal'],'grade-1'));
        $email=new class implements EmailSenderInterface { public array $sent=[]; public function send(int $s,string $to,string $name,string $subject,string $body): void { $this->sent[]=$to; } };
        $whats=new class implements WhatsAppSenderInterface { public function isConfigured(int $s): bool { return false; } public function send(int $s,string $p,string $b): void {} };
        $result=(new NotificationDispatcher($repo,$email,$whats))->dispatch(1);
        self::assertSame(1,$result['sent']);
        self::assertCount(1,$repo->internal);
        self::assertStringContainsString('Ana',$repo->internal[0]['body']);
    }
}
