<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
use Pslms\Activities\Domain\Port\Wave2RepositoryInterface;
final class Wave2Service {
    public function __construct(private readonly Wave2RepositoryInterface $repository) {}
    public function vote(Activity $activity,int $customerId,int $optionIndex): void {
        $this->assertType($activity,'choice');
        $options=$activity->content['options']??[];
        if (!isset($options[$optionIndex])) { throw new \DomainException('Choice option does not exist.'); }
        $this->repository->saveChoiceResponse(
            new ChoiceResponse($activity->shopId,$activity->id??0,$activity->courseId,$customerId,$optionIndex),
            (bool)($activity->content['allow_change']??false)
        );
    }
    /** @param array<string,mixed> $answers */
    public function submitFeedback(Activity $activity,int $customerId,array $answers): void {
        $this->assertType($activity,'feedback');
        foreach (($activity->content['questions']??[]) as $index=>$question) {
            $key='q'.$index;
            if (!empty($question['required']) && (!isset($answers[$key])||trim((string)$answers[$key])==='')) {
                throw new \DomainException('Required feedback question was not answered.');
            }
            if (($question['type']??'')==='scale' && isset($answers[$key]) && $answers[$key]!=='') {
                $value=(int)$answers[$key];
                if ($value<1||$value>5) { throw new \DomainException('Feedback scale must be between 1 and 5.'); }
            }
            if (($question['type']??'')==='choice' && isset($answers[$key]) && $answers[$key]!=='' && !in_array((string)$answers[$key],array_map('strval',$question['options']??[]),true)) {
                throw new \DomainException('Feedback choice is outside options.');
            }
        }
        $this->repository->saveFeedbackResponse(
            new FeedbackResponse($activity->shopId,$activity->id??0,$activity->courseId,$customerId,$answers),
            (bool)($activity->content['allow_multiple']??false)
        );
    }
    public function addGlossaryEntry(Activity $activity,int $customerId,string $term,string $definition): int {
        $this->assertType($activity,'glossary');
        if (empty($activity->content['allow_student_entries'])) { throw new \DomainException('Student glossary entries are not allowed.'); }
        $approved=empty($activity->content['require_approval']);
        return $this->repository->saveGlossaryEntry(new GlossaryEntry($activity->shopId,$activity->id??0,$activity->courseId,trim($term),trim($definition),$customerId,$approved));
    }
    public function createForumTopic(Activity $activity,int $customerId,string $subject,string $message): int {
        $this->assertType($activity,'forum');
        return $this->repository->saveForumTopic(new ForumTopic($activity->shopId,$activity->id??0,$activity->courseId,$customerId,trim($subject)),trim($message));
    }
    public function replyForum(Activity $activity,int $topicId,int $customerId,string $message): int {
        $this->assertType($activity,'forum');
        return $this->repository->saveForumPost(new ForumPost($activity->shopId,$activity->id??0,$topicId,$customerId,trim($message)));
    }
    private function assertType(Activity $activity,string $type): void {
        if ($activity->type!==$type) { throw new \DomainException('Activity type mismatch.'); }
        if ($activity->id===null) { throw new \DomainException('Activity id is required.'); }
    }
}
