<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
use Pslms\Admin\Domain\Port\AdminRepositoryInterface;
final class AdminReportService {
    public const REPORTS=['enrolments','progress','grades','quizzes','communication','media','files','audit'];
    public function __construct(private readonly AdminRepositoryInterface $repository) {}
    public function csv(int $shopId,string $report,?int $courseId): string {
        if (!in_array($report,self::REPORTS,true)) { throw new \InvalidArgumentException('Unknown report.'); }
        $rows=$this->repository->reportRows($shopId,$report,$courseId,1000);
        $handle=fopen('php://temp','r+');
        if ($rows===[]) {
            fputcsv($handle,['empty']);
        } else {
            fputcsv($handle,array_keys($rows[0]));
            foreach ($rows as $row) { fputcsv($handle,array_map(fn($v)=>is_scalar($v)||$v===null?$v:json_encode($v),$row)); }
        }
        rewind($handle);
        $csv=stream_get_contents($handle);
        fclose($handle);
        return $csv===false?'':$csv;
    }
}
