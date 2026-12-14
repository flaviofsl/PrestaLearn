<?php
declare(strict_types=1);
namespace Pslms\Engagement\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Engagement\Domain\EngagementService;
use Pslms\Engagement\Infrastructure\Doctrine\DoctrineEngagementRepository;
final class EngagementServiceTest extends TestCase {
    private function service(): EngagementService {
        $repo=(new \ReflectionClass(DoctrineEngagementRepository::class))->newInstanceWithoutConstructor();
        return new EngagementService($repo);
    }
    public function testRejectsInvalidEventGroupBadgeCompetencyAndRating(): void {
        $s=$this->service(); $now=new \DateTimeImmutable('2026-12-14 10:00:00');
        foreach ([
            fn()=>$s->createEvent(1,null,null,null,' ','','course',$now),
            fn()=>$s->createEvent(1,null,null,null,'Aula','','course',$now,$now->modify('-1 hour')),
            fn()=>$s->createGroup(1,5,' '),
            fn()=>$s->createBadge(1,null,'Badge','','invalid'),
            fn()=>$s->createCompetency(1,null,null,'','Titulo'),
            fn()=>$s->rateCompetency(1,1,10,'expert'),
        ] as $call) {
            try { $call(); self::fail('Expected InvalidArgumentException'); }
            catch (\InvalidArgumentException) { self::assertTrue(true); }
        }
    }
}
