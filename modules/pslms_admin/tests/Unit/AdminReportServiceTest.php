<?php
declare(strict_types=1);
namespace Pslms\Admin\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Admin\Domain\AdminDashboardService;
use Pslms\Admin\Domain\AdminReportService;
use Pslms\Admin\Domain\Port\AdminRepositoryInterface;
final class AdminReportServiceTest extends TestCase {
    public function testCsvAndSearchGuard(): void {
        $repo=new class implements AdminRepositoryInterface {
            public function dashboard(int $s): array { return ['courses'=>null]; }
            public function search(int $s,string $t): array { return ['courses'=>[['id'=>1,'label'=>'PHP','detail'=>'php']]]; }
            public function reportRows(int $s,string $r,?int $c,int $l=1000): array { return [['course_id'=>5,'customer_id'=>10,'status'=>'active']]; }
            public function health(int $s): array { return []; }
            public function expireEnrolments(int $s): int { return 0; }
        };
        $csv=(new AdminReportService($repo))->csv(1,'enrolments',5);
        self::assertStringContainsString('course_id,customer_id,status',$csv);
        self::assertStringContainsString('5,10,active',$csv);
        self::assertSame([],(new AdminDashboardService($repo))->search(1,'a'));
        self::assertArrayHasKey('courses',(new AdminDashboardService($repo))->search(1,'php'));
    }
}
