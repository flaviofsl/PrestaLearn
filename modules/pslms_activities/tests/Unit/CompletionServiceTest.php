<?php
declare(strict_types=1);
namespace Pslms\Activities\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\Completion;
use Pslms\Activities\Domain\CompletionService;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
final class CompletionServiceTest extends TestCase {
    public function testCompletionIsIdempotent(): void {
        $repo=new class implements ActivityRepositoryInterface {
            public ?Completion $saved=null;
            public function save(Activity $a): int { return 1; }
            public function find(int $s,int $id): ?Activity { return null; }
            public function listForCourse(int $s,int $c,bool $v): array { return []; }
            public function listByShop(int $s,int $limit=200): array { return []; }
            public function archive(int $s,int $id): void {}
            public function findCompletion(int $s,int $a,int $cu): ?Completion { return $this->saved; }
            public function saveCompletion(Completion $c): void { $this->saved=$c; }
            public function completionsForCustomer(int $s,int $c,int $cu): array { return $this->saved?[$this->saved->activityId=>$this->saved]:[]; }
            public function courseIdBySlug(int $s,string $slug): ?int { return 5; }
            public function sectionsForCourse(int $s,int $c): array { return []; }
        };
        $service=new CompletionService($repo);
        $activity=new Activity(1,5,1,'page','Pagina','',['content_html'=>'<p>Oi</p>'],0,true,'view',9);
        $first=$service->complete($activity,10,new \DateTimeImmutable('2026-12-14'));
        $second=$service->complete($activity,10,new \DateTimeImmutable('2026-12-20'));
        self::assertSame('2026-12-14',$first->completedAt?->format('Y-m-d'));
        self::assertSame('2026-12-14',$second->completedAt?->format('Y-m-d'));
    }
}
