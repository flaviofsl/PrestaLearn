<?php
declare(strict_types=1);
namespace Pslms\Quiz\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Quiz\Domain\BehaviourCalculator;
final class BehaviourCalculatorTest extends TestCase {
    public function testBehaviours(): void {
        $calc=new BehaviourCalculator();
        self::assertSame(8.0,$calc->apply('adaptive',10,10,['tries'=>3])['mark']);
        self::assertSame(10.0,$calc->apply('adaptivenopenalty',10,10,['tries'=>3])['mark']);
        self::assertSame(15.0,$calc->apply('deferredcbm',10,10,['certainty'=>3])['mark']);
        self::assertSame(-20.0,$calc->apply('immediatecbm',0,10,['certainty'=>3])['mark']);
        self::assertSame('immediate',$calc->apply('immediatefeedback',10,10,[])['feedback_mode']);
        self::assertSame(8.0,$calc->apply('interactive',10,10,['hints_used'=>2])['mark']);
        self::assertSame(0.0,$calc->apply('informationitem',10,10,[])['mark']);
        self::assertSame('manual',$calc->apply('manualgraded',null,10,[])['feedback_mode']);
    }
}
