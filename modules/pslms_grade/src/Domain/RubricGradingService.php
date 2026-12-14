<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
use Pslms\Grade\Domain\Port\AuditLoggerInterface;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
use Pslms\Grade\Domain\Port\RubricRepositoryInterface;
final class RubricGradingService {
    public function __construct(
        private readonly RubricRepositoryInterface $rubrics,
        private readonly GradeRepositoryInterface $grades,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function create(Rubric $rubric,?int $actorId=null): int {
        $id=$this->rubrics->save($rubric);
        $this->audit->log($rubric->shopId,'employee',$actorId,'rubric.created','rubric',$id,['course_id'=>$rubric->courseId,'kind'=>$rubric->kind]);
        return $id;
    }
    /** Corrige por rubrica/guia e, se houver item, grava nota escalada no gradebook. */
    public function grade(int $shopId,int $rubricId,int $customerId,array $selections,string $feedback='',?int $itemId=null,?int $activityId=null,?int $actorId=null): array {
        $rubric=$this->rubrics->find($shopId,$rubricId);
        if ($rubric===null) { throw new \DomainException('Rubric not found.'); }
        if ($customerId<=0) { throw new \DomainException('Customer is required.'); }
        $result=$rubric->score($selections);
        $gradingId=$this->rubrics->saveGrading($shopId,$rubricId,$rubric->courseId,$customerId,$itemId,$activityId,$selections,$result,$feedback,$actorId);
        $gradeValue=null;
        if ($itemId!==null&&$itemId>0) {
            $item=$this->grades->findItem($shopId,$itemId);
            if ($item===null||$item->courseId!==$rubric->courseId) { throw new \DomainException('Grade item not found in rubric course.'); }
            $gradeValue=round(($result['percent']/100)*$item->maxGrade,4);
            $this->grades->saveGrade(new Grade($shopId,$itemId,$rubric->courseId,$customerId,$gradeValue,$feedback,'rubric',true),false);
        }
        $this->audit->log($shopId,'employee',$actorId,'rubric.graded','rubric_grading',$gradingId,[
            'rubric_id'=>$rubricId,'course_id'=>$rubric->courseId,'customer_id'=>$customerId,'item_id'=>$itemId,'percent'=>$result['percent'],
        ]);
        return $result+['grading_id'=>$gradingId,'grade_value'=>$gradeValue];
    }
    /** Monta criterios a partir do formulario: uma linha por criterio. */
    public static function criteriaFromText(string $kind,string $text): array {
        $criteria=[];
        foreach (preg_split('/\r?\n/',$text)?:[] as $line) {
            $line=trim($line);
            if ($line==='') { continue; }
            if ($kind==='guide') {
                [$title,$max]=array_pad(explode('|',$line,2),2,'10');
                $criteria[]=['title'=>trim($title),'max_points'=>(float)trim($max)];
            } else {
                $parts=array_map('trim',explode('|',$line));
                $title=array_shift($parts);
                $levels=[];
                foreach ($parts as $part) {
                    [$label,$points]=array_pad(explode(':',$part,2),2,'0');
                    $levels[]=['label'=>trim($label),'points'=>(float)trim($points)];
                }
                if ($levels===[]) { $levels=[['label'=>'Nao atende','points'=>0],['label'=>'Atende','points'=>10]]; }
                $criteria[]=['title'=>$title,'levels'=>$levels];
            }
        }
        return $criteria;
    }
}
