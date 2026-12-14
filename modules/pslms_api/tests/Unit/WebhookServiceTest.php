<?php
declare(strict_types=1);
namespace Pslms\Api\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
use Pslms\Api\Domain\Port\WebhookHttpClientInterface;
use Pslms\Api\Domain\Port\WebhookRepositoryInterface;
use Pslms\Api\Domain\WebhookDelivery;
use Pslms\Api\Domain\WebhookEndpoint;
use Pslms\Api\Domain\WebhookSecretCipher;
use Pslms\Api\Domain\WebhookService;
use Pslms\Api\Domain\WebhookSigner;
final class WebhookServiceTest extends TestCase {
    public function testCipherSignerAndDispatch(): void {
        $cipher=new WebhookSecretCipher(base64_encode(str_repeat('k',32)));
        $encrypted=$cipher->encrypt('whsec_test');
        self::assertSame('whsec_test',$cipher->decrypt($encrypted));
        $signer=new WebhookSigner();
        $signature=$signer->signature('whsec_test',1000,'{"ok":true}');
        self::assertTrue($signer->verify('whsec_test',1000,'{"ok":true}',$signature,300,1100));
        self::assertFalse($signer->verify('whsec_test',1000,'{"ok":false}',$signature,300,1100));

        $repo=new class implements WebhookRepositoryInterface {
            public array $endpoints=[]; public array $deliveries=[]; public array $delivered=[];
            public function saveEndpoint(WebhookEndpoint $e): int { $id=count($this->endpoints)+1; $this->endpoints[]=new WebhookEndpoint($e->shopId,$e->name,$e->url,$e->events,$e->secretCiphertext,true,$id); return $id; }
            public function endpoints(int $s,bool $a=false): array { return $this->endpoints; }
            public function findEndpoint(int $s,int $id): ?WebhookEndpoint { return $this->endpoints[0]??null; }
            public function deactivateEndpoint(int $s,int $id): void {}
            public function enqueueFromOutbox(int $s,int $l=100): int {
                if ($this->deliveries!==[]) { return 0; }
                $this->deliveries[] = new WebhookDelivery($s,1,9,'student.enrolled',['customer_id'=>10],'pending',0,1);
                return 1;
            }
            public function enqueueManual(WebhookEndpoint $e,string $event,array $p): int { return 2; }
            public function dueDeliveries(int $s,int $l=100): array { return array_values(array_filter($this->deliveries,fn($d)=>$d->status==='pending')); }
            public function markDelivered(int $s,int $id,int $status): void { $this->delivered[]=$id; foreach($this->deliveries as $d){if($d->id===$id){$d->status='delivered';}} }
            public function markRetry(int $s,int $id,?int $status,string $e,int $delay): void {}
            public function markFailed(int $s,int $id,?int $status,string $e): void {}
            public function recentDeliveries(int $s,int $l=100): array { return []; }
        };
        $http=new class implements WebhookHttpClientInterface {
            public array $headers=[]; public string $body='';
            public function post(string $url,string $body,array $headers): int { $this->body=$body; $this->headers=$headers; return 204; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new WebhookService($repo,$cipher,$signer,$http,$audit);
        $created=$service->createEndpoint(1,'CRM','https://example.com/hook',['student.enrolled','invalid']);
        self::assertStringStartsWith('whsec_',$created['secret']);
        $result=$service->dispatch(1);
        self::assertSame(1,$result['sent']);
        self::assertSame('student.enrolled',$http->headers['X-Pslms-Event']);
        self::assertTrue($signer->verify($created['secret'],(int)$http->headers['X-Pslms-Timestamp'],$http->body,$http->headers['X-Pslms-Signature'],300,(int)$http->headers['X-Pslms-Timestamp']));
    }
}
