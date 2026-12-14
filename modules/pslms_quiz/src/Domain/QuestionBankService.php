<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
use Doctrine\DBAL\Connection;
/** Banco de questoes: tag, comentario, historico, uso, estatistica e acao em massa. */
final class QuestionBankService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function tag(int $shopId,int $questionId,string $tag): void {
        $tag=mb_strtolower(trim($tag));
        if ($tag==='') { throw new \InvalidArgumentException('Tag is required.'); }
        $this->connection->executeStatement(
            "INSERT IGNORE INTO `{$this->prefix}pslms_qbank_tag` (id_shop,question_id,tag,created_at) VALUES (:shop,:question,:tag,:now)",
            ['shop'=>$shopId,'question'=>$questionId,'tag'=>$tag,'now'=>gmdate('Y-m-d H:i:s')]
        );
    }
    public function comment(int $shopId,int $questionId,?int $actorId,string $comment): int {
        $this->connection->insert($this->prefix.'pslms_qbank_comment',[
            'id_shop'=>$shopId,'question_id'=>$questionId,'actor_id'=>$actorId,'comment'=>trim($comment),'created_at'=>gmdate('Y-m-d H:i:s'),
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function recordHistory(int $shopId,int $questionId,?int $actorId,string $action,array $snapshot): void {
        $this->connection->insert($this->prefix.'pslms_qbank_history',[
            'id_shop'=>$shopId,'question_id'=>$questionId,'actor_id'=>$actorId,'action'=>$action,
            'snapshot_json'=>json_encode($snapshot,JSON_THROW_ON_ERROR),'created_at'=>gmdate('Y-m-d H:i:s'),
        ]);
    }
    /** @return array<int,array<string,mixed>> */
    public function usage(int $shopId,int $questionId): array {
        return $this->connection->fetchAllAssociative(
            "SELECT quiz_id, mark, position FROM `{$this->prefix}pslms_quiz_question` WHERE id_shop=:shop AND question_id=:question",
            ['shop'=>$shopId,'question'=>$questionId]
        );
    }
    /** Estatistica simples: tentativas, media de nota e taxa de acerto cheio. */
    public function statistics(int $shopId,int $questionId): array {
        $row=$this->connection->fetchAssociative(
            "SELECT COUNT(*) AS attempts, COALESCE(AVG(mark_awarded),0) AS average_mark FROM `{$this->prefix}pslms_quiz_answer` WHERE id_shop=:shop AND question_id=:question AND graded=1",
            ['shop'=>$shopId,'question'=>$questionId]
        ) ?: ['attempts'=>0,'average_mark'=>0];
        return ['attempts'=>(int)$row['attempts'],'average_mark'=>round((float)$row['average_mark'],4),'usage_count'=>count($this->usage($shopId,$questionId))];
    }
    /** @param int[] $questionIds */
    public function bulkMove(int $shopId,array $questionIds,int $categoryId): int {
        $count=0;
        foreach ($questionIds as $questionId) {
            $count+=$this->connection->executeStatement(
                "UPDATE `{$this->prefix}pslms_qbank_question` SET category_id=:category, updated_at=:now WHERE id_shop=:shop AND id_pslms_qbank_question=:id",
                ['category'=>$categoryId,'now'=>gmdate('Y-m-d H:i:s'),'shop'=>$shopId,'id'=>(int)$questionId]
            );
        }
        return $count;
    }
    /** @param int[] $questionIds */
    public function bulkTag(int $shopId,array $questionIds,string $tag): int {
        foreach ($questionIds as $questionId) { $this->tag($shopId,(int)$questionId,$tag); }
        return count($questionIds);
    }
}
