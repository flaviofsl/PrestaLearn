<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Enrolment\Application\EnrolFromOrderHandler;
use Pslms\Enrolment\Domain\CourseSummary;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\OrderSummary;
use Pslms\Enrolment\Domain\Port\AuditLoggerInterface;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
use Pslms\Enrolment\Domain\Port\EventRecorderInterface;
use Pslms\Enrolment\Domain\Port\OrderReaderInterface;
final class EnrolFromOrderHandlerTest extends TestCase {
    public function testPaidOrderEnrolsOnceAndUnpaidDoesNot(): void {
        $repo=new class implements EnrolmentRepositoryInterface {
            public array $items=[]; private int $next=1;
            public function findByIdempotencyKey(int $s,int $c,int $cu,string $m,string $st,string $si): ?Enrolment {
                foreach($this->items as $e){ if($e->shopId===$s&&$e->courseId===$c&&$e->customerId===$cu&&$e->method===$m&&$e->sourceType===$st&&$e->sourceId===$si) return $e; } return null;
            }
            public function save(Enrolment $e): int { $id=$this->next++; $this->items[]=new Enrolment($e->shopId,$e->courseId,$e->customerId,$e->method,$e->status,$e->sourceType,$e->sourceId,$e->orderId,$e->orderDetailId,$e->startsAt,$e->endsAt,$id); return $id; }
            public function updateStatus(int $s,int $id,string $status): void {}
            public function listForCustomer(int $s,int $cu): array { return $this->items; }
            public function listByShop(int $s,int $limit=200): array { return $this->items; }
            public function listExpiredActive(\DateTimeImmutable $now,int $limit=500): array { return []; }
            public function findActive(int $s,int $c,int $cu): ?Enrolment { return $this->items[0]??null; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $at,?int $ai,string $a,string $et,?int $ei,array $p=[]): void {} };
        $events=new class implements EventRecorderInterface { public function record(int $s,string $n,array $p): void {} };
        $catalog=new class implements CourseCatalogInterface {
            public function coursesByProduct(int $s,int $p,int $pa): array { return [new CourseSummary($s,5,'Curso','curso',true,30)]; }
            public function course(int $s,int $c): ?CourseSummary { return new CourseSummary($s,$c,'Curso','curso',true,30); }
        };
        $orders=new class implements OrderReaderInterface {
            public bool $paid=true;
            public function order(int $id): ?OrderSummary { return new OrderSummary($id,1,10,$this->paid,[['orderDetailId'=>99,'productId'=>7,'productAttributeId'=>0]]); }
        };
        $handler=new EnrolFromOrderHandler($orders,$catalog,new EnrolmentService($repo,$audit,$events));
        $handler(123); $handler(123);
        self::assertCount(1,$repo->items);
        $orders->paid=false;
        self::assertSame([],$handler(124));
        self::assertCount(1,$repo->items);
    }
}
