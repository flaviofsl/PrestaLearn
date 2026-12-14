<?php
declare(strict_types=1);
namespace Pslms\Api\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Api\Domain\ApiException;
use Pslms\Api\Domain\ApiToken;
use Pslms\Api\Domain\ApiTokenService;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
final class ApiTokenServiceTest extends TestCase {
    public function testTokenScopeAndRateLimit(): void {
        $repo=new class implements ApiRepositoryInterface {
            public array $tokens=[]; public int $recent=0;
            public function saveToken(ApiToken $t): int { $id=count($this->tokens)+1; $this->tokens[]=new ApiToken($t->shopId,$t->name,$t->tokenHash,$t->scopes,$t->rateLimitPerMinute,$t->allowedIps,null,null,$id); return $id; }
            public function findTokenByHash(string $h): ?ApiToken { foreach($this->tokens as $t){if(hash_equals($t->tokenHash,$h)){return $t;}} return null; }
            public function tokens(int $s): array { return $this->tokens; }
            public function revokeToken(int $s,int $id): void { foreach($this->tokens as $t){if($t->id===$id){$t->revokedAt='2026-12-14 12:00:00';}} }
            public function touchToken(int $id): void {}
            public function recentRequestCount(int $id,int $seconds=60): int { return $this->recent; }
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
        };
        $audit=new class implements AuditLoggerInterface { public function log(int $s,string $a,?int $id,string $ac,string $e,?int $eid,array $p=[]): void {} };
        $service=new ApiTokenService($repo,$audit);
        $created=$service->create(1,'CRM',['courses:read','invalid:write'],2);
        self::assertStringStartsWith('pslms_',$created['token']);
        $token=$service->authenticate('Bearer '.$created['token'],'courses:read');
        self::assertSame(['courses:read'],$token->scopes);
        try { $service->authenticate('Bearer '.$created['token'],'grades:read'); self::fail('scope should fail'); }
        catch (ApiException $e) { self::assertSame(403,$e->status); }
        $repo->recent=2;
        try { $service->authenticate('Bearer '.$created['token'],'courses:read'); self::fail('rate should fail'); }
        catch (ApiException $e) { self::assertSame(429,$e->status); }
    }
}
