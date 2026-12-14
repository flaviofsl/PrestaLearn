<?php
declare(strict_types=1);
namespace Pslms\Quiz\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\QuestionGrader;
final class QuestionTypesTest extends TestCase {
    public function testMissingTypesGrade(): void {
        $grader=new QuestionGrader();
        $q=fn(string $type,array $options,array $correct):Question=>new Question(1,5,1,$type,'T','Text',$options,$correct);
        self::assertSame(10.0,$grader->grade($q('calculated',['variables'=>['a'=>2]],['formula'=>'{a}*3+1','tolerance'=>0.01]),['value'=>7],10));
        self::assertSame(10.0,$grader->grade($q('calculatedsimple',['variables'=>['a'=>2]],['formula'=>'{a}+1']),['value'=>3],10));
        self::assertSame(10.0,$grader->grade($q('calculatedmulti',['variables'=>['a'=>2],'choices'=>['{a}+1','9']],['formula'=>'{a}+1']),['choices'=>[0]],10));
        self::assertSame(5.0,$grader->grade($q('ddwtos',[],['placements'=>['z1'=>'A','z2'=>'B']]),['placements'=>['z1'=>'A','z2'=>'X']],10));
        self::assertSame(10.0,$grader->grade($q('ddmarker',[],['placements'=>['z1'=>['x'=>0.5,'y'=>0.5,'radius'=>0.1]]]),['placements'=>['z1'=>['x'=>0.55,'y'=>0.5]]],10));
        self::assertSame(10.0,$grader->grade($q('gapselect',[],['placements'=>['z1'=>'A']]),['placements'=>['z1'=>'A']],10));
        self::assertSame(10.0,$grader->grade($q('ddimageortext',[],['placements'=>['z1'=>'A']]),['placements'=>['z1'=>'A']],10));
        self::assertSame(0.0,$grader->grade($q('description',[],[]),[],10));
        self::assertSame(5.0,$grader->grade($q('multianswer',[],['subquestions'=>[['answers'=>['Paris']],['answers'=>['Londres']]]]),['subanswers'=>['paris','x']],10));
        self::assertSame(5.0,$grader->grade($q('ordering',['items'=>['A','B']],['order'=>['A','B']]),['order'=>['A','X']],10));
        self::assertSame(10.0,$grader->grade($q('randomsamatch',[],['pairs'=>['Term'=>'X']]),['pairs'=>['Term'=>'X']],10));
    }
}
