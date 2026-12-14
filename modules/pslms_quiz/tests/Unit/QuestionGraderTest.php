<?php
declare(strict_types=1);
namespace Pslms\Quiz\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Quiz\Domain\Attempt;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\QuestionGrader;
final class QuestionGraderTest extends TestCase {
    public function testQuestionTypes(): void {
        $grader=new QuestionGrader();
        $multi=new Question(1,5,0,'multichoice','M','Qual?',['choices'=>['A','B','C'],'multiple'=>true],['choices'=>[0,1]],10);
        self::assertSame(0.0,$grader->grade($multi,['choices'=>[0,2]],10));
        self::assertSame(10.0,$grader->grade($multi,['choices'=>[0,1]],10));
        $short=new Question(1,5,0,'shortanswer','S','Capital?',['answers'=>[]],['answers'=>['Paris']],2);
        self::assertSame(2.0,$grader->grade($short,['text'=>' paris '],2));
        $numerical=new Question(1,5,0,'numerical','N','Quanto?',['value'=>0],['value'=>10,'tolerance'=>0.5],3);
        self::assertSame(3.0,$grader->grade($numerical,['value'=>10.4],3));
        $matching=new Question(1,5,0,'matching','Match','Ligue',['definitions'=>['X','Y']],['pairs'=>['A'=>'X','B'=>'Y']],4);
        self::assertSame(2.0,$grader->grade($matching,['pairs'=>['A'=>'X','B'=>'X']],4));
        $essay=new Question(1,5,0,'essay','E','Disserte',[],[],5);
        self::assertNull($grader->grade($essay,['text'=>'Texto'],5));
    }
    public function testFinalPercentMethods(): void {
        $grader=new QuestionGrader();
        $attempts=[
            new Attempt(1,9,5,10,1,'graded',null,null,80,100,80),
            new Attempt(1,9,5,10,2,'graded',null,null,60,100,60),
        ];
        self::assertSame(80.0,$grader->finalPercent('highest',$attempts));
        self::assertSame(60.0,$grader->finalPercent('latest',$attempts));
        self::assertSame(70.0,$grader->finalPercent('average',$attempts));
    }
}
