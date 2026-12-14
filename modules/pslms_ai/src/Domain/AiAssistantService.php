<?php
declare(strict_types=1);
namespace Pslms\Ai\Domain;
use Pslms\Ai\Domain\Port\AiProviderInterface;
final class AiAssistantService {
    public function __construct(private readonly AiProviderInterface $provider) {}
    public function summarizeCourse(string $courseTitle,string $content): string {
        return $this->ask('You summarize online course content for teachers. Answer in Portuguese, concise and factual.',
            "Course: {$courseTitle}\n\nContent:\n{$content}\n\nSummarize objectives, topics and likely student doubts.");
    }
    public function draftQuiz(string $courseTitle,string $content,int $questionCount=5): string {
        return $this->ask('You draft quiz questions for teachers to review. Never claim the draft is approved.',
            "Course: {$courseTitle}\n\nContent:\n{$content}\n\nDraft {$questionCount} multiple choice questions with answer key.");
    }
    public function improveText(string $text,string $instruction='Improve clarity without changing meaning.'): string {
        return $this->ask('You are an editor inside an LMS. Return only the revised text in Portuguese.',
            "Instruction: {$instruction}\n\nText:\n{$text}");
    }
    private function ask(string $system,string $user): string {
        if (!$this->provider->isConfigured()) {
            throw new \DomainException('AI provider is not configured. Set PSLMS_AI_PROVIDER, PSLMS_AI_API_KEY and PSLMS_AI_MODEL.');
        }
        return $this->provider->complete($system,$user);
    }
}
