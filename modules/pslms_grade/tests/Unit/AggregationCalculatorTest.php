<?php
declare(strict_types=1);
namespace Pslms\Grade\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Grade\Domain\AggregationCalculator;
use Pslms\Grade\Domain\Grade;
use Pslms\Grade\Domain\GradeItem;
final class AggregationCalculatorTest extends TestCase {
    public function testMeanWeightedAndSum(): void {
        $calculator=new AggregationCalculator();
        $a=new GradeItem(1,5,1,null,'manual','A',10,1,true,1);
        $b=new GradeItem(1,5,1,null,'manual','B',100,3,true,2);
        $grades=[1=>new Grade(1,1,5,10,8),2=>new Grade(1,2,5,10,50)];
        self::assertSame(65.0,$calculator->categoryPercent('mean',[$a,$b],$grades));
        self::assertSame(57.5,$calculator->categoryPercent('weighted_mean',[$a,$b],$grades));
        self::assertEqualsWithDelta(52.727,$calculator->categoryPercent('sum',[$a,$b],$grades),0.001);
    }
    public function testLetter(): void {
        $calculator=new AggregationCalculator();
        self::assertSame('B',$calculator->letterFor(82,[['letter'=>'A','min_percent'=>90],['letter'=>'B','min_percent'=>80]]));
    }
}
