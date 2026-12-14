<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
use Pslms\Grade\Domain\Port\AuditLoggerInterface;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
/** Importacao de notas CSV e XML. Direct vira chamada de servico, sem arquivo. */
final class GradeImportService {
    public function __construct(
        private readonly GradeRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /** CSV com cabecalho customer_id,item_id,grade,feedback */
    public function importCsv(int $shopId,int $courseId,string $content,?int $actorId=null): int {
        $lines=array_values(array_filter(array_map('trim',explode("\n",$content))));
        if ($lines===[]) { return 0; }
        $header=array_map('trim',str_getcsv(array_shift($lines)));
        $count=0;
        foreach ($lines as $line) {
            $row=array_combine($header,str_getcsv($line));
            if ($row===false) { continue; }
            $this->save($shopId,$courseId,(int)($row['customer_id']??0),(int)($row['item_id']??0),(float)($row['grade']??0),(string)($row['feedback']??''));
            $count++;
        }
        $this->audit->log($shopId,'employee',$actorId,'grade.imported','grade',null,['course_id'=>$courseId,'rows'=>$count,'format'=>'csv']);
        return $count;
    }
    public function importXml(int $shopId,int $courseId,string $content,?int $actorId=null): int {
        $xml=@simplexml_load_string($content);
        if ($xml===false) { throw new \InvalidArgumentException('Invalid grade XML.'); }
        $count=0;
        foreach ($xml->grade as $node) {
            $this->save($shopId,$courseId,(int)$node->customer_id,(int)$node->item_id,(float)$node->grade,(string)($node->feedback??''));
            $count++;
        }
        $this->audit->log($shopId,'employee',$actorId,'grade.imported','grade',null,['course_id'=>$courseId,'rows'=>$count,'format'=>'xml']);
        return $count;
    }
    public function importDirect(int $shopId,int $courseId,int $customerId,int $itemId,float $grade,string $feedback=''): void {
        $this->save($shopId,$courseId,$customerId,$itemId,$grade,$feedback);
    }
    private function save(int $shopId,int $courseId,int $customerId,int $itemId,float $grade,string $feedback): void {
        $item=$this->repository->findItem($shopId,$itemId);
        if ($item===null||$item->courseId!==$courseId) { throw new \DomainException('Grade item not found in course.'); }
        if ($customerId<=0||$grade<0||$grade>$item->maxGrade) { throw new \DomainException('Invalid imported grade.'); }
        $this->repository->saveGrade(new Grade($shopId,$itemId,$courseId,$customerId,$grade,trim($feedback),'import',true),false);
    }
}
