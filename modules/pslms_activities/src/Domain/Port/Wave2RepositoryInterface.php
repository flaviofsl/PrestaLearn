<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain\Port;
use Pslms\Activities\Domain\ChoiceResponse;
use Pslms\Activities\Domain\FeedbackResponse;
use Pslms\Activities\Domain\ForumPost;
use Pslms\Activities\Domain\ForumTopic;
use Pslms\Activities\Domain\GlossaryEntry;
interface Wave2RepositoryInterface {
    public function saveChoiceResponse(ChoiceResponse $response,bool $allowChange): void;
    public function findChoiceResponse(int $shopId,int $activityId,int $customerId): ?ChoiceResponse;
    /** @return array<int,int> option index => votes */
    public function choiceResults(int $shopId,int $activityId): array;
    public function saveFeedbackResponse(FeedbackResponse $response,bool $allowMultiple): void;
    public function countFeedbackResponses(int $shopId,int $activityId,int $customerId): int;
    public function saveGlossaryEntry(GlossaryEntry $entry): int;
    /** @return GlossaryEntry[] */
    public function glossaryEntries(int $shopId,int $activityId,string $search='',bool $onlyApproved=true): array;
    public function saveForumTopic(ForumTopic $topic,string $firstMessage): int;
    public function saveForumPost(ForumPost $post): int;
    /** @return ForumTopic[] */
    public function forumTopics(int $shopId,int $activityId,bool $onlyVisible=true): array;
    /** @return ForumPost[] */
    public function forumPosts(int $shopId,int $topicId,bool $onlyVisible=true): array;
    public function hideForumTopic(int $shopId,int $topicId): void;
    public function hideForumPost(int $shopId,int $postId): void;
}
