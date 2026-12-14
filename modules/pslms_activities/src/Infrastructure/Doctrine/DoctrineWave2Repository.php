<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\ChoiceResponse;
use Pslms\Activities\Domain\FeedbackResponse;
use Pslms\Activities\Domain\ForumPost;
use Pslms\Activities\Domain\ForumTopic;
use Pslms\Activities\Domain\GlossaryEntry;
use Pslms\Activities\Domain\Port\Wave2RepositoryInterface;
final class DoctrineWave2Repository implements Wave2RepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveChoiceResponse(ChoiceResponse $r,bool $allowChange): void {
        $existing=$this->findChoiceResponse($r->shopId,$r->activityId,$r->customerId);
        if ($existing!==null && !$allowChange) { throw new \DomainException('Choice already answered.'); }
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_choice_response (id_shop,activity_id,course_id,customer_id,option_index,created_at,updated_at) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE option_index=VALUES(option_index),updated_at=VALUES(updated_at)',[$r->shopId,$r->activityId,$r->courseId,$r->customerId,$r->optionIndex,$now,$now]);
    }
    public function findChoiceResponse(int $shopId,int $activityId,int $customerId): ?ChoiceResponse {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_choice_response WHERE id_shop=? AND activity_id=? AND customer_id=?',[$shopId,$activityId,$customerId]);
        return $row===false?null:new ChoiceResponse((int)$row['id_shop'],(int)$row['activity_id'],(int)$row['course_id'],(int)$row['customer_id'],(int)$row['option_index']);
    }
    public function choiceResults(int $shopId,int $activityId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT option_index,COUNT(*) votes FROM '._DB_PREFIX_.'pslms_choice_response WHERE id_shop=? AND activity_id=? GROUP BY option_index',[$shopId,$activityId]);
        $results=[]; foreach($rows as $r){$results[(int)$r['option_index']]=(int)$r['votes'];}
        return $results;
    }
    public function saveFeedbackResponse(FeedbackResponse $r,bool $allowMultiple): void {
        if (!$allowMultiple && $this->countFeedbackResponses($r->shopId,$r->activityId,$r->customerId)>0) { throw new \DomainException('Feedback already submitted.'); }
        $this->connection->insert(_DB_PREFIX_.'pslms_feedback_response',['id_shop'=>$r->shopId,'activity_id'=>$r->activityId,'course_id'=>$r->courseId,'customer_id'=>$r->customerId,'answers_json'=>json_encode($r->answers,JSON_THROW_ON_ERROR),'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
    }
    public function countFeedbackResponses(int $shopId,int $activityId,int $customerId): int {
        return (int)$this->connection->fetchOne('SELECT COUNT(*) FROM '._DB_PREFIX_.'pslms_feedback_response WHERE id_shop=? AND activity_id=? AND customer_id=?',[$shopId,$activityId,$customerId]);
    }
    public function saveGlossaryEntry(GlossaryEntry $e): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_glossary_entry',['id_shop'=>$e->shopId,'activity_id'=>$e->activityId,'course_id'=>$e->courseId,'customer_id'=>$e->customerId,'term'=>$e->term,'definition'=>$e->definition,'approved'=>$e->approved?1:0,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function glossaryEntries(int $shopId,int $activityId,string $search='',bool $onlyApproved=true): array {
        $sql='SELECT * FROM '._DB_PREFIX_.'pslms_glossary_entry WHERE id_shop=? AND activity_id=?'.($onlyApproved?' AND approved=1':'');
        $params=[$shopId,$activityId];
        if (trim($search)!=='') { $sql.=' AND (term LIKE ? OR definition LIKE ?)'; $params[]='%'.$search.'%'; $params[]='%'.$search.'%'; }
        $sql.=' ORDER BY term';
        $rows=$this->connection->fetchAllAssociative($sql,$params);
        return array_map(fn(array $r):GlossaryEntry=>new GlossaryEntry((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(string)$r['term'],(string)$r['definition'],isset($r['customer_id'])?(int)$r['customer_id']:null,(bool)$r['approved'],(int)$r['id_pslms_glossary_entry']),$rows);
    }
    public function saveForumTopic(ForumTopic $topic,string $firstMessage): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->beginTransaction();
        try {
            $this->connection->insert(_DB_PREFIX_.'pslms_forum_topic',['id_shop'=>$topic->shopId,'activity_id'=>$topic->activityId,'course_id'=>$topic->courseId,'customer_id'=>$topic->customerId,'subject'=>$topic->subject,'visible'=>$topic->visible?1:0,'created_at'=>$now,'updated_at'=>$now]);
            $topicId=(int)$this->connection->lastInsertId();
            $this->connection->insert(_DB_PREFIX_.'pslms_forum_post',['id_shop'=>$topic->shopId,'activity_id'=>$topic->activityId,'topic_id'=>$topicId,'customer_id'=>$topic->customerId,'message'=>$firstMessage,'visible'=>1,'created_at'=>$now]);
            $this->connection->commit();
            return $topicId;
        } catch (\Throwable $e) { $this->connection->rollBack(); throw $e; }
    }
    public function saveForumPost(ForumPost $post): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_forum_post',['id_shop'=>$post->shopId,'activity_id'=>$post->activityId,'topic_id'=>$post->topicId,'customer_id'=>$post->customerId,'message'=>$post->message,'visible'=>$post->visible?1:0,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function forumTopics(int $shopId,int $activityId,bool $onlyVisible=true): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_forum_topic WHERE id_shop=? AND activity_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY updated_at DESC,created_at DESC',[$shopId,$activityId]);
        return array_map(fn(array $r):ForumTopic=>new ForumTopic((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(int)$r['customer_id'],(string)$r['subject'],(bool)$r['visible'],(int)$r['id_pslms_forum_topic']),$rows);
    }
    public function forumPosts(int $shopId,int $topicId,bool $onlyVisible=true): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_forum_post WHERE id_shop=? AND topic_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY created_at,id_pslms_forum_post',[$shopId,$topicId]);
        return array_map(fn(array $r):ForumPost=>new ForumPost((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['topic_id'],(int)$r['customer_id'],(string)$r['message'],(bool)$r['visible'],(int)$r['id_pslms_forum_post']),$rows);
    }
    public function hideForumTopic(int $shopId,int $topicId): void { $this->connection->update(_DB_PREFIX_.'pslms_forum_topic',['visible'=>0],['id_shop'=>$shopId,'id_pslms_forum_topic'=>$topicId]); }
    public function hideForumPost(int $shopId,int $postId): void { $this->connection->update(_DB_PREFIX_.'pslms_forum_post',['visible'=>0],['id_shop'=>$shopId,'id_pslms_forum_post'=>$postId]); }
}
