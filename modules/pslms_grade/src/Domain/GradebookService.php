<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
use Pslms\Grade\Domain\Port\AuditLoggerInterface;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
final class GradebookService {
    public function __construct(
        private readonly GradeRepositoryInterface $repository,
        private readonly AggregationCalculator $calculator,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function createCategory(GradeCategory $category,?int $actorId): int {
        $id=$this->repository->saveCategory($category);
        $this->audit->log($category->shopId,'employee',$actorId,'grade.category_created','grade_category',$id,['course_id'=>$category->courseId]);
        return $id;
    }
    public function createItem(GradeItem $item,?int $actorId): int {
        $id=$this->repository->saveItem($item);
        $this->audit->log($item->shopId,'employee',$actorId,'grade.item_created','grade_item',$id,['course_id'=>$item->courseId,'source_type'=>$item->sourceType]);
        return $id;
    }
    public function saveManualGrade(int $shopId,int $itemId,int $customerId,float $grade,string $feedback,?int $actorId): void {
        $item=$this->repository->findItem($shopId,$itemId);
        if ($item===null) { throw new \DomainException('Grade item not found.'); }
        if ($grade<0||$grade>$item->maxGrade) { throw new \DomainException('Grade is outside max_grade.'); }
        $this->repository->saveGrade(new Grade($shopId,$itemId,$item->courseId,$customerId,$grade,trim($feedback),'manual',true),false);
        $this->audit->log($shopId,'employee',$actorId,'grade.manual_saved','grade_item',$itemId,['customer_id'=>$customerId,'grade'=>$grade]);
    }
    /**
     * @return array{categories:array<int,array{category:GradeCategory,items:GradeItem[],percent:?float}>,grades:array<int,Grade>,course_percent:?float,letter:?string}
     */
    public function studentReport(int $shopId,int $courseId,int $customerId,bool $onlyVisible=true): array {
        $categories=$this->repository->categories($shopId,$courseId);
        $items=$this->repository->items($shopId,$courseId,$onlyVisible);
        $grades=$this->repository->gradesForCustomer($shopId,$courseId,$customerId);
        $itemsByCategory=[];
        foreach ($items as $item) { $itemsByCategory[$item->categoryId][]=$item; }
        $reportCategories=[]; $categoryPercents=[];
        foreach ($categories as $category) {
            $categoryItems=$itemsByCategory[$category->id??0]??[];
            $percent=$this->calculator->categoryPercent($category->aggregation,$categoryItems,$grades);
            $reportCategories[]=['category'=>$category,'items'=>$categoryItems,'percent'=>$percent];
            $categoryPercents[]=['category'=>$category,'percent'=>$percent];
        }
        // Itens sem categoria cadastrada entram em categoria implicita de media ponderada.
        $knownCategoryIds=array_map(fn(GradeCategory $c):int=>$c->id??0,$categories);
        $orphanItems=array_values(array_filter($items,fn(GradeItem $i):bool=>!in_array($i->categoryId,$knownCategoryIds,true)));
        if ($orphanItems!==[]) {
            $implicit=new GradeCategory($shopId,$courseId,'Grades','weighted_mean',1.0,999,0);
            $percent=$this->calculator->categoryPercent('weighted_mean',$orphanItems,$grades);
            $reportCategories[]=['category'=>$implicit,'items'=>$orphanItems,'percent'=>$percent];
            $categoryPercents[]=['category'=>$implicit,'percent'=>$percent];
        }
        $coursePercent=$this->calculator->coursePercent($categoryPercents);
        return [
            'categories'=>$reportCategories,
            'grades'=>$grades,
            'course_percent'=>$coursePercent,
            'letter'=>$this->calculator->letterFor($coursePercent,$this->repository->letters($shopId,$courseId)),
        ];
    }
}
