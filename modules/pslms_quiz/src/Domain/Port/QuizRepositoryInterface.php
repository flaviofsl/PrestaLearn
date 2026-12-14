<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain\Port;
use Pslms\Quiz\Domain\Answer;
use Pslms\Quiz\Domain\Attempt;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\Quiz;
interface QuizRepositoryInterface {
    public function saveCategory(int $shopId,int $courseId,string $title): int;
    /** @return array<int,array{id:int,course_id:int,title:string}> */
    public function categories(int $shopId,int $courseId): array;
    public function saveQuestion(Question $question): int;
    public function findQuestion(int $shopId,int $questionId): ?Question;
    /** @return Question[] */
    public function questions(int $shopId,int $courseId): array;
    public function saveQuiz(Quiz $quiz): int;
    public function findQuiz(int $shopId,int $quizId): ?Quiz;
    /** @return Quiz[] */
    public function quizzes(int $shopId,int $courseId,bool $onlyVisible=false): array;
    public function addQuestionToQuiz(int $shopId,int $quizId,int $questionId,float $mark,int $position): void;
    /** @return array<int,array{question:Question,mark:float,position:int}> */
    public function quizQuestions(int $shopId,int $quizId): array;
    public function saveAttempt(Attempt $attempt): int;
    public function findAttempt(int $shopId,int $attemptId): ?Attempt;
    public function openAttempt(int $shopId,int $quizId,int $customerId): ?Attempt;
    /** @return Attempt[] */
    public function attempts(int $shopId,int $quizId,int $customerId): array;
    public function saveAnswer(Answer $answer): void;
    /** @return array<int,Answer> indexed by question id */
    public function answers(int $shopId,int $attemptId): array;
    public function gradeEssayAnswer(int $shopId,int $attemptId,int $questionId,float $markAwarded,string $feedback): void;
    public function courseIdBySlug(int $shopId,string $slug): ?int;
}
