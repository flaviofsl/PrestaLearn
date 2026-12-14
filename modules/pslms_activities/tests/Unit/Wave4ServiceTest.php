<?php
declare(strict_types=1);
namespace Pslms\Activities\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\BigBlueButtonSigner;
use Pslms\Activities\Domain\ExternalTracking;
use Pslms\Activities\Domain\LtiSigner;
use Pslms\Activities\Domain\Port\Wave4RepositoryInterface;
use Pslms\Activities\Domain\Wave4Service;
final class Wave4ServiceTest extends TestCase {
    public function testScormTrackingCompletesAndKeepsScore(): void {
        $repo=new class implements Wave4RepositoryInterface {
            public ?ExternalTracking $saved=null;
            public function saveTracking(ExternalTracking $t): void { $this->saved=$t; }
            public function findTracking(int $s,int $a,int $c): ?ExternalTracking { return $this->saved; }
        };
        $service=new Wave4Service($repo);
        $activity=new Activity(1,5,1,'scorm','SCORM','',['launch_url'=>'https://example.com/index.html','version'=>'1.2'],0,true,'manual',30);
        self::assertFalse($service->recordTracking($activity,10,['status'=>'incomplete','score'=>40]));
        self::assertTrue($service->recordTracking($activity,10,['status'=>'passed','score'=>90,'suspend_data'=>'abc']));
        self::assertSame('passed',$repo->saved?->status);
        self::assertSame(90.0,$repo->saved?->score);
    }
    public function testLtiAndBigBlueButtonSignatures(): void {
        $lti=new LtiSigner();
        $params=$lti->signLaunch('https://tool.example/launch',['resource_link_id'=>'30','user_id'=>'10'],'key','secret',1700000000,'nonce123');
        self::assertSame($lti->signature('POST','https://tool.example/launch',$params,'secret'),$params['oauth_signature']);
        $bbb=new BigBlueButtonSigner();
        $url=$bbb->signedUrl('https://bbb.example','join',['meetingID'=>'m1','fullName'=>'Aluno','password'=>'attendee'],'secret');
        self::assertStringContainsString('checksum='.sha1('joinmeetingID=m1&fullName=Aluno&password=attendee'.'secret'),$url);
    }
}
