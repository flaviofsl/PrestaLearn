<?php
declare(strict_types=1);
namespace Pslms\Api\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Api\Domain\ApiException;
use Pslms\Api\Domain\ApiToken;
use Pslms\Api\Domain\ApiWriteService;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
final class ApiWriteServiceTest extends TestCase {
    public function testIdempotentWriteReplaysAndConflicts(): void {
        $repo=new class implements ApiRepositoryInterface {
            public array $idem=[]; public int $enrolments=0;
            public function saveToken(ApiToken $t): int { return 1; }
            public function findTokenByHash(string $h): ?ApiToken { return null; }
            public function tokens(int $s): array { return []; }
            public function revokeToken(int $s,int $id): void {}
            public function touchToken(int $id): void {}
            public function recentRequestCount(int $id,int $seconds=60): int { return 0; }
            public function logRequest(int $s,?int $t,string $m,string $r,int $status,int $d): void {}
            public function courses(int $s,int $p,int $pp): array { return []; }
            public function coursesTotal(int $s): int { return 0; }
            public function course(int $s,int $c): ?array { return null; }
            public function courseActivities(int $s,int $c): array { return []; }
            public function student(int $s,int $c): ?array { return null; }
            public function enrolments(int $s,?int $c,?int $cu,int $p,int $pp): array { return []; }
            public function studentProgress(int $s,int $c): array { return []; }
            public function studentGrades(int $s,int $c): array { return []; }
            public function courseMediaProgress(int $s,int $c): array { return []; }
            public function summary(int $s): array { return []; }
            public function findIdempotency(int $t,string $k): ?array { return $this->idem[$t.':'.$k]??null; }
            public function saveIdempotency(int $s,int $t,string $k,string $h,int $status,array $r): void { $this->idem[$t.':'.$k]=['body_hash'=>$h,'status'=>$status,'response'=>$r]; }
            public function createEnrolment(int $s,int $c,int $cu,?string $a,?string $b,string $source): array { $this->enrolments++; return ['id'=>7,'course_id'=>$c,'customer_id'=>$cu,'status'=>'active']; }
            public function updateEnrolmentStatus(int $s,int $id,string $status): ?array { return ['id'=>$id,'status'=>$status]; }
            public function queueNotification(int $s,int $cu,string $b,array $channels,string $d): array { return ['notification_ids'=>[1]]; }
            public function grantRole(int $s,int $cu,string $r,int $c): array { return ['role'=>$r]; }
            public function studentCertificates(int $s,int $cu): array { return []; }
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new ApiWriteService($repo,$audit);
        $token=new ApiToken(1,'CRM','hash',['enrolments:write'],120,'',null,null,3);
        $body='{"course_id":5,"customer_id":10}';
        $first=$service->idempotent($token,'key-1',$body,fn()=> $service->createEnrolment($token,json_decode($body,true),'key-1'));
        $second=$service->idempotent($token,'key-1',$body,fn()=> $service->createEnrolment($token,json_decode($body,true),'key-1'));
        self::assertSame(201,$first['status']);
        self::assertSame($first,$second);
        self::assertSame(1,$repo->enrolments);
        try {
            $service->idempotent($token,'key-1','{"course_id":6,"customer_id":10}',fn()=> $service->createEnrolment($token,['course_id'=>6,'customer_id'=>10],'key-1'));
            self::fail('conflict expected');
        } catch (ApiException $e) { self::assertSame(409,$e->status); }
        try {
            $service->idempotent($token,null,$body,fn()=> $service->createEnrolment($token,json_decode($body,true),''));
            self::fail('key required');
        } catch (ApiException $e) { self::assertSame(422,$e->status); }
    }
}
