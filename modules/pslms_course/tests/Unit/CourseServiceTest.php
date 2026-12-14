<?php
declare(strict_types=1);
namespace Pslms\Course\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Course\Domain\Course;
use Pslms\Course\Domain\CourseCategory;
use Pslms\Course\Domain\CourseSection;
use Pslms\Course\Domain\CourseService;
use Pslms\Course\Domain\Port\AuditLoggerInterface;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
use Pslms\Course\Domain\Port\EnrolmentCheckerInterface;
use Pslms\Course\Domain\Port\ProductReaderInterface;
final class CourseServiceTest extends TestCase {
    public function testLinkProductRequiresVirtualProduct(): void {
        $service=new CourseService($this->repo(),$this->products(false),$this->checker(false),$this->audit());
        $this->expectException(\DomainException::class);
        $service->linkProduct(1,5,7,0,99);
    }
    public function testFormatCannotChangeAfterEnrolment(): void {
        $service=new CourseService($this->repo(),$this->products(true),$this->checker(true),$this->audit());
        $this->expectException(\DomainException::class);
        $service->update(new Course(1,'PHP-01','php','PHP','','weeks',true,null,null,null,null,5),99);
    }
    private function repo(): CourseRepositoryInterface {
        return new class implements CourseRepositoryInterface {
            public function save(Course $c): int { return $c->id??5; }
            public function find(int $s,int $id): ?Course { return new Course($s,'PHP-01','php','PHP','','topics',true,null,null,null,null,$id); }
            public function findBySlug(int $s,string $slug): ?Course { return null; }
            public function listByShop(int $s,int $limit=200): array { return []; }
            public function coursesByProduct(int $s,int $p,int $pa): array { return []; }
            public function linkProduct(int $s,int $c,int $p,int $pa): void {}
            public function unlinkProduct(int $s,int $c,int $p,int $pa): void {}
            public function saveSection(CourseSection $section): int { return 1; }
            public function sections(int $s,int $c): array { return []; }
            public function saveCategory(CourseCategory $category): int { return 1; }
            public function categories(int $s): array { return []; }
            public function linkCategory(int $s,int $c,int $cat): void {}
        };
    }
    private function products(bool $virtual): ProductReaderInterface {
        return new class($virtual) implements ProductReaderInterface {
            public function __construct(private bool $virtual) {}
            public function isVirtualProduct(int $s,int $p): ?bool { return $this->virtual; }
        };
    }
    private function checker(bool $has): EnrolmentCheckerInterface {
        return new class($has) implements EnrolmentCheckerInterface {
            public function __construct(private bool $has) {}
            public function hasActiveEnrolment(int $s,int $c,int $cu): bool { return $this->has; }
            public function hasAnyEnrolment(int $s,int $c): bool { return $this->has; }
            public function denyReason(int $s,int $c,int $cu): ?string { return $this->has?null:'not_enrolled'; }
            public function hasTeacherOrManagerRole(int $s,int $c,int $cu): bool { return false; }
        };
    }
    private function audit(): AuditLoggerInterface {
        return new class implements AuditLoggerInterface {
            public function log(int $s,string $at,?int $ai,string $a,string $et,?int $ei,array $p=[]): void {}
        };
    }
}
