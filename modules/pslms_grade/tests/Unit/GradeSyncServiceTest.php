<?php
declare(strict_types=1);
namespace Pslms\Grade\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Grade\Domain\Grade;
use Pslms\Grade\Domain\GradeCategory;
use Pslms\Grade\Domain\GradeItem;
use Pslms\Grade\Domain\GradeSyncService;
use Pslms\Grade\Domain\Port\ActivityGradeSourceInterface;
use Pslms\Grade\Domain\Port\AuditLoggerInterface;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
final class GradeSyncServiceTest extends TestCase {
    public function testSyncCreatesItemAndRespectsOverride(): void {
        $repo=new class implements GradeRepositoryInterface {
            public array $items=[]; public array $grades=[];
            public function saveCategory(GradeCategory $c): int { return 1; }
            public function categories(int $s,int $c): array { return []; }
            public function saveItem(GradeItem $i): int { $id=count($this->items)+1; $this->items[$id]=new GradeItem($i->shopId,$i->courseId,$i->categoryId,$i->activityId,$i->sourceType,$i->title,$i->maxGrade,$i->weight,$i->visible,$id); return $id; }
            public function findItem(int $s,int $id): ?GradeItem { return $this->items[$id]??null; }
            public function findItemByActivity(int $s,int $a,?string $sourceType=null): ?GradeItem { foreach($this->items as $item){if($item->activityId===$a&&($sourceType===null||$item->sourceType===$sourceType)){return $item;}} return null; }
            public function items(int $s,int $c,bool $v=false): array { return array_values($this->items); }
            public function saveGrade(Grade $g,bool $respectOverride=true): void {
                $key=$g->itemId.'-'.$g->customerId;
                if ($respectOverride && isset($this->grades[$key]) && $this->grades[$key]->overridden) { return; }
                $this->grades[$key]=$g;
            }
            public function gradesForCustomer(int $s,int $c,int $cu): array { return []; }
            public function gradesForCourse(int $s,int $c): array { return array_values($this->grades); }
            public function letters(int $s,int $c): array { return []; }
            public function courseIdBySlug(int $s,string $slug): ?int { return 5; }
        };
        $source=new class implements ActivityGradeSourceInterface {
            public function gradedActivities(int $shopId): array {
                return [['activity_id'=>20,'course_id'=>5,'type'=>'assign','title'=>'Tarefa','max_grade'=>10.0,'customer_id'=>10,'grade'=>8.0,'feedback'=>'Bom']];
            }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new GradeSyncService($repo,$source,$audit);
        self::assertSame(1,$service->sync(1));
        self::assertCount(1,$repo->items);
        $repo->saveGrade(new Grade(1,1,5,10,9,'Manual','manual',true),false);
        $service->sync(1);
        self::assertSame(9.0,$repo->grades['1-10']->grade);
    }
}
