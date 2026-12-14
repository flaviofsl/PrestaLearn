<?php
declare(strict_types=1);
namespace Pslms\Grade\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Grade\Domain\LatePenaltyCalculator;
use Pslms\Grade\Domain\Rubric;
final class GradeExtrasTest extends TestCase {
    public function testPenaltyAndRubric(): void {
        $result=(new LatePenaltyCalculator())->apply(80,100,new \DateTimeImmutable('2026-12-10'),new \DateTimeImmutable('2026-12-13'),5,50,1);
        self::assertSame(3,$result['late_days']);
        self::assertSame(10.0,$result['penalty_percent']);
        self::assertSame(70.0,$result['grade']);
        $rubric=new Rubric(1,5,'Trabalho','rubric',[
            ['title'=>'Conteudo','levels'=>[['label'=>'Fraco','points'=>0],['label'=>'Bom','points'=>10]]],
            ['title'=>'Forma','levels'=>[['label'=>'Fraco','points'=>0],['label'=>'Bom','points'=>5]]],
        ]);
        self::assertSame(15.0,$rubric->score([1,1])['points']);
        $guide=new Rubric(1,5,'Guia','guide',[['title'=>'Clareza','max_points'=>10]]);
        self::assertSame(80.0,$guide->score([8])['percent']);
    }
}
