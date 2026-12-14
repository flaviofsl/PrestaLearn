<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Enrolment\Domain\Enrolment;
final class EnrolmentAccessTest extends TestCase {
    public function testDenyReasons(): void {
        $now=new \DateTimeImmutable('2026-12-14');
        self::assertNull((new Enrolment(1,5,10,'order','active','order_detail','1',1,1,$now,null))->denyReasonAt($now));
        self::assertSame('enrolment_suspended',(new Enrolment(1,5,10,'manual','suspended'))->denyReasonAt($now));
        self::assertSame('enrolment_expired',(new Enrolment(1,5,10,'manual','active','','',null,null,null,new \DateTimeImmutable('2026-01-01')))->denyReasonAt($now));
    }
}
