<?php
declare(strict_types=1);
namespace Pslms\Quiz\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\QuestionFormatService;
use Pslms\Quiz\Domain\Port\QuizRepositoryInterface;
final class QuestionFormatServiceTest extends TestCase {
    public function testGiftXmlAikenRoundTrip(): void {
        $repo=new class implements QuizRepositoryInterface {
            public array $questions=[];
            public function saveCategory(int $s,int $c,string $title): int { return 1; }
            public function categories(int $s,int $c): array { return []; }
            public function saveQuestion(Question $q): int { $this->questions[]=$q; return count($this->questions); }
            public function findQuestion(int $s,int $id): ?Question { return null; }
            public function questions(int $s,int $c): array { return $this->questions; }
            public function saveQuiz(\Pslms\Quiz\Domain\Quiz $q): int { return 1; }
            public function findQuiz(int $s,int $id): ?\Pslms\Quiz\Domain\Quiz { return null; }
            public function quizzes(int $s,int $c,bool $v=false): array { return []; }
            public function addQuestionToQuiz(int $s,int $quiz,int $question,float $mark,int $position): void {}
            public function quizQuestions(int $s,int $quiz): array { return []; }
            public function saveAttempt(\Pslms\Quiz\Domain\Attempt $a): int { return 1; }
            public function findAttempt(int $s,int $id): ?\Pslms\Quiz\Domain\Attempt { return null; }
            public function attempts(int $s,int $quiz,int $customer): array { return []; }
            public function openAttempt(int $s,int $quiz,int $customer): ?\Pslms\Quiz\Domain\Attempt { return null; }
            public function saveAnswer(\Pslms\Quiz\Domain\Answer $answer): void {}
            public function gradeEssayAnswer(int $s,int $attempt,int $question,float $mark,string $feedback): void {}
            public function answers(int $s,int $attempt): array { return []; }
            public function courseIdBySlug(int $s,string $slug): ?int { return 5; }
        };
        $service=new QuestionFormatService($repo);
        self::assertSame(2,$service->import(1,5,1,'gift',"::Capital:: Capital da Franca? {=Paris ~Londres}\n\n::Verdade:: PHP e linguagem {T}"));
        self::assertStringContainsString('Paris',$service->export(1,5,'gift'));
        self::assertStringContainsString('<quiz>',$service->export(1,5,'xml'));
        self::assertStringContainsString('ANSWER: A',$service->export(1,5,'aiken'));
        self::assertSame(1,$service->import(1,5,1,'aiken',"2+2?\nA. 4\nB. 5\nANSWER: A"));
    }
}
