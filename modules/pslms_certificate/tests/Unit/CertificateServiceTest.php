<?php
declare(strict_types=1);
namespace Pslms\Certificate\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Certificate\Domain\Certificate;
use Pslms\Certificate\Domain\CertificatePdfGenerator;
use Pslms\Certificate\Domain\CertificateService;
use Pslms\Certificate\Domain\CompletionEvaluator;
use Pslms\Certificate\Domain\CompletionRule;
use Pslms\Certificate\Domain\CompletionSnapshot;
use Pslms\Certificate\Domain\Port\AuditLoggerInterface;
use Pslms\Certificate\Domain\Port\CertificateRepositoryInterface;
use Pslms\Certificate\Domain\Port\EventRecorderInterface;
final class CertificateServiceTest extends TestCase {
    public function testCompletionIssueAndPdf(): void {
        $repo=new class implements CertificateRepositoryInterface {
            public ?int $completionId=null; public array $certificates=[];
            public function saveRule(CompletionRule $r): int { return 1; }
            public function findRule(int $s,int $c): CompletionRule { return new CompletionRule($s,$c,100,70,0,false,false,true,[1],[2],[3]); }
            public function snapshot(int $s,int $c,int $cu,bool $m=false): CompletionSnapshot { return new CompletionSnapshot($s,$c,$cu,9,true,1,[1],80,[2],[3],10); }
            public function saveCompletion(int $s,int $c,int $cu,?int $e,float $a,?float $g,array $r,string $o): int { return $this->completionId ??= 5; }
            public function findCompletionId(int $s,int $c,int $cu): ?int { return $this->completionId; }
            public function completions(int $s,?int $c=null): array { return []; }
            public function activeStudentIds(int $s,int $c): array { return [10]; }
            public function saveTemplate(int $s,?int $c,string $n,string $h): int { return 1; }
            public function findTemplate(int $s,int $c): ?array { return null; }
            public function issue(Certificate $cert): int { $id=count($this->certificates)+1; $this->certificates[]=new Certificate($cert->shopId,$cert->courseId,$cert->customerId,$cert->completionId,$cert->publicCode,$cert->studentName,$cert->courseTitle,$cert->workloadMinutes,$cert->completedAt,$cert->issuedAt,$cert->gradePercent,$cert->templateId,$cert->templateVersion,$cert->status,'',null,$id); return $id; }
            public function findCertificate(int $s,int $id): ?Certificate { foreach($this->certificates as $c){if($c->id===$id){return $c;}} return null; }
            public function findByCode(string $code): ?Certificate { foreach($this->certificates as $c){if($c->publicCode===$code){return $c;}} return null; }
            public function findIssuedForCompletion(int $s,int $completionId): ?Certificate { foreach($this->certificates as $c){if($c->completionId===$completionId&&$c->status==='issued'){return $c;}} return null; }
            public function certificatesForStudent(int $s,int $cu): array { return $this->certificates; }
            public function certificates(int $s,?int $c=null): array { return $this->certificates; }
            public function revoke(int $s,int $id,string $r): void { foreach($this->certificates as $c){if($c->id===$id){$c->status='revoked';$c->revokeReason=$r;}} }
            public function markReplaced(int $s,int $id,int $newId): void { foreach($this->certificates as $c){if($c->id===$id){$c->status='replaced';$c->replacedById=$newId;}} }
            public function courseInfo(int $s,int $c): ?array { return ['title'=>'PHP','workload_minutes'=>600,'slug'=>'php']; }
            public function courseIdBySlug(int $s,string $slug): ?int { return 5; }
            public function studentName(int $cu): string { return 'Ana Silva'; }
            public function canReview(int $s,int $c,int $cu): bool { return false; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $events=new class implements EventRecorderInterface { public array $names=[]; public function record(int $s,string $n,array $p): void { $this->names[]=$n; } };
        $service=new CertificateService($repo,new CompletionEvaluator(),$audit,$events);
        $result=$service->recalculate(1,5,10);
        self::assertTrue($result['evaluation']->completed);
        self::assertNotNull($result['certificate']);
        self::assertContains('CourseCompleted',$events->names);
        self::assertContains('CertificateIssued',$events->names);
        $again=$service->recalculate(1,5,10);
        self::assertSame($result['certificate']->id,$again['certificate']->id);
        $pdf=(new CertificatePdfGenerator())->generate($result['certificate'],'https://example.com/certificado/'.$result['certificate']->publicCode);
        self::assertStringStartsWith('%PDF-1.4',$pdf);
        self::assertStringContainsString($result['certificate']->publicCode,$pdf);
    }
    public function testMissingCriteria(): void {
        $rule=new CompletionRule(1,5,100,70,7,true);
        $snapshot=new CompletionSnapshot(1,5,10,9,true,2,[1],60,[],[],2,false);
        $evaluation=(new CompletionEvaluator())->evaluate($rule,$snapshot);
        self::assertFalse($evaluation->completed);
        self::assertContains('activity_percent',$evaluation->missing);
        self::assertContains('grade_percent',$evaluation->missing);
        self::assertContains('min_days',$evaluation->missing);
        self::assertContains('manual_approval',$evaluation->missing);
    }
}
