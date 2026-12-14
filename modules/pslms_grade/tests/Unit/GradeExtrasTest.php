<?php
declare(strict_types=1);
namespace Pslms\Grade\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Grade\Domain\LatePenaltyCalculator;
use Pslms\Grade\Domain\Grade;
use Pslms\Grade\Domain\GradeItem;
use Pslms\Grade\Domain\Rubric;
use Pslms\Grade\Domain\RubricGradingService;
final class GradeExtrasTest extends TestCase {
    public function testPenaltyAndRubric(): void {
        $result=(new LatePenaltyCalculator())->apply(80,100,new \DateTimeImmutable('2026-12-10'),new \DateTimeImmutable('2026-12-13'),5,50,1);
        self::assertSame(3,$result['late_days']);
        self::assertSame(10.0,$result['penalty_percent']);
        self::assertSame(70.0,$result['grade']);
        $rubric=new Rubric(1,5,'Trabalho','rubric',[
            ['title'=>'Conteudo','levels'=>[['label'=>'Fraco','points'=>0],['label'=>'Bom','points'=>10]]],
            ['title'=>'Forma','levels'=>[['label'=>'Fraco','points'=>0],['label'=>'Bom','points'=>5]]],
        ]);
        self::assertSame(15.0,$rubric->score([1,1])['points']);
        $guide=new Rubric(1,5,'Guia','guide',[['title'=>'Clareza','max_points'=>10]]);
        self::assertSame(80.0,$guide->score([8])['percent']);
    }

    public function testRubricGradingPostsScaledGrade(): void {
        $rubrics=new class implements \Pslms\Grade\Domain\Port\RubricRepositoryInterface {
            public array $gradings=[];
            public function save(Rubric $rubric): int { return 7; }
            public function find(int $shopId,int $rubricId): ?Rubric {
                return new Rubric(1,5,'Trabalho','rubric',[
                    ['title'=>'Conteudo','levels'=>[['label'=>'Fraco','points'=>0],['label'=>'Bom','points'=>10]]],
                ],7);
            }
            public function rubrics(int $shopId,int $courseId): array { return []; }
            public function saveGrading(int $shopId,int $rubricId,int $courseId,int $customerId,?int $itemId,?int $activityId,array $selections,array $result,string $feedback,?int $actorId): int {
                $this->gradings[]=$result; return 1;
            }
            public function gradings(int $shopId,int $courseId): array { return $this->gradings; }
        };
        $grades=new class implements \Pslms\Grade\Domain\Port\GradeRepositoryInterface {
            public ?Grade $saved=null;
            public function saveCategory(\Pslms\Grade\Domain\GradeCategory $category): int { return 1; }
            public function categories(int $shopId,int $courseId): array { return []; }
            public function saveItem(GradeItem $item): int { return 1; }
            public function findItem(int $shopId,int $itemId): ?GradeItem { return new GradeItem(1,5,0,null,'manual','Trabalho',100,1,true,$itemId); }
            public function findItemByActivity(int $shopId,int $activityId,?string $sourceType=null): ?GradeItem { return null; }
            public function items(int $shopId,int $courseId,bool $onlyVisible=false): array { return []; }
            public function saveGrade(Grade $grade,bool $respectOverride=true): void { $this->saved=$grade; }
            public function gradesForCustomer(int $shopId,int $courseId,int $customerId): array { return []; }
            public function gradesForCourse(int $shopId,int $courseId): array { return []; }
            public function letters(int $shopId,int $courseId): array { return []; }
            public function courseIdBySlug(int $shopId,string $slug): ?int { return 5; }
        };
        $audit=new class implements \Pslms\Grade\Domain\Port\AuditLoggerInterface {
            public function log(int $shopId,string $actorType,?int $actorId,string $action,string $entityType,?int $entityId,array $metadata=[]): void {}
        };
        $result=(new RubricGradingService($rubrics,$grades,$audit))->grade(1,7,99,[1],'Muito bom',3,null,1);
        self::assertSame(100.0,$result['percent']);
        self::assertSame(100.0,$result['grade_value']);
        self::assertSame('rubric',$grades->saved->source);
        self::assertSame([['title'=>'Clareza','max_points'=>10.0]],RubricGradingService::criteriaFromText('guide','Clareza | 10'));
    }
}
