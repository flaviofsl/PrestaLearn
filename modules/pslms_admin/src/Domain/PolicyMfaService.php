<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
use Doctrine\DBAL\Connection;
/** Politica versionada com aceite, MFA TOTP e relatorio fino por curso/aluno. */
final class PolicyMfaService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function publishPolicy(int $shopId,string $code,string $version,string $title,string $body): int {
        $this->ensureTables();
        $this->connection->insert($this->prefix.'pslms_policy',[
            'id_shop'=>$shopId,'code'=>$code,'version'=>$version,'title'=>$title,'body'=>$body,'created_at'=>gmdate('Y-m-d H:i:s'),
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function acceptPolicy(int $shopId,int $policyId,int $customerId): bool {
        $this->ensureTables();
        return $this->connection->executeStatement(
            "INSERT IGNORE INTO `{$this->prefix}pslms_policy_acceptance` (id_shop,policy_id,customer_id,accepted_at) VALUES (:shop,:policy,:customer,:now)",
            ['shop'=>$shopId,'policy'=>$policyId,'customer'=>$customerId,'now'=>gmdate('Y-m-d H:i:s')]
        )>0;
    }
    public function hasAccepted(int $shopId,string $code,string $version,int $customerId): bool {
        $this->ensureTables();
        $count=$this->connection->fetchOne(
            "SELECT COUNT(*) FROM `{$this->prefix}pslms_policy_acceptance` a JOIN `{$this->prefix}pslms_policy` p ON p.id_shop=a.id_shop AND p.id_pslms_policy=a.policy_id WHERE a.id_shop=:shop AND p.code=:code AND p.version=:version AND a.customer_id=:customer",
            ['shop'=>$shopId,'code'=>$code,'version'=>$version,'customer'=>$customerId]
        );
        return (int)$count>0;
    }
    /** TOTP RFC 6238, segredo base32 gerado para o autenticador do usuario. */
    public function generateTotpSecret(): string {
        $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret='';
        foreach (str_split(random_bytes(20)) as $byte) { $secret.=$alphabet[ord($byte)%32]; }
        return $secret;
    }
    public function verifyTotp(string $secret,string $code,?int $timestamp=null): bool {
        $timestamp ??= time();
        foreach ([-1,0,1] as $window) {
            if (hash_equals($this->totp($secret,$timestamp+$window*30),trim($code))) { return true; }
        }
        return false;
    }
    public function totp(string $secret,int $timestamp): string {
        $key=$this->base32Decode($secret);
        $counter=pack('N*',0).pack('N*',intdiv($timestamp,30));
        $hash=hash_hmac('sha1',$counter,$key,true);
        $offset=ord($hash[19])&0x0f;
        $value=((ord($hash[$offset])&0x7f)<<24)|((ord($hash[$offset+1])&0xff)<<16)|((ord($hash[$offset+2])&0xff)<<8)|(ord($hash[$offset+3])&0xff);
        return str_pad((string)($value%1000000),6,'0',STR_PAD_LEFT);
    }
    public function courseReport(int $shopId,int $courseId): array {
        return [
            'enrolments'=>$this->safe("SELECT status,COUNT(*) AS total FROM `{$this->prefix}pslms_enrolment` WHERE id_shop=:shop AND course_id=:course GROUP BY status",['shop'=>$shopId,'course'=>$courseId]),
            'activity_completions'=>$this->safe("SELECT COUNT(*) AS total FROM `{$this->prefix}pslms_activity_completion` WHERE id_shop=:shop AND course_id=:course AND completed_at IS NOT NULL",['shop'=>$shopId,'course'=>$courseId]),
            'average_grade_percent'=>$this->safe("SELECT COALESCE(AVG(g.grade/NULLIF(i.max_grade,0)*100),0) AS average_percent FROM `{$this->prefix}pslms_grade_grade` g JOIN `{$this->prefix}pslms_grade_item` i ON i.id_shop=g.id_shop AND i.id_pslms_grade_item=g.item_id WHERE g.id_shop=:shop AND g.course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'quiz_attempts'=>$this->safe("SELECT status,COUNT(*) AS total,COALESCE(AVG(percent),0) AS average_percent FROM `{$this->prefix}pslms_quiz_attempt` WHERE id_shop=:shop AND course_id=:course GROUP BY status",['shop'=>$shopId,'course'=>$courseId]),
            'completions'=>$this->safe("SELECT COUNT(*) AS total FROM `{$this->prefix}pslms_course_completion` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
        ];
    }
    public function studentReport(int $shopId,int $customerId): array {
        return [
            'enrolments'=>$this->safe("SELECT course_id,status FROM `{$this->prefix}pslms_enrolment` WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]),
            'grades'=>$this->safe("SELECT course_id,item_id,grade FROM `{$this->prefix}pslms_grade_grade` WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]),
            'quiz_attempts'=>$this->safe("SELECT quiz_id,course_id,status,percent FROM `{$this->prefix}pslms_quiz_attempt` WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]),
            'certificates'=>$this->safe("SELECT course_title,public_code,status FROM `{$this->prefix}pslms_certificate` WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]),
        ];
    }
    private function ensureTables(): void {
        $this->connection->executeStatement("CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_policy` (`id_pslms_policy` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `code` VARCHAR(64) NOT NULL, `version` VARCHAR(32) NOT NULL, `title` VARCHAR(255) NOT NULL, `body` LONGTEXT NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_policy`), UNIQUE KEY `uniq_shop_code_version` (`id_shop`,`code`,`version`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->connection->executeStatement("CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_policy_acceptance` (`id_shop` INT UNSIGNED NOT NULL, `policy_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `accepted_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`policy_id`,`customer_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
    private function safe(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); }
        catch (\Doctrine\DBAL\Exception) { return []; }
    }
    private function base32Decode(string $secret): string {
        $alphabet='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits=0; $value=0; $output='';
        foreach (str_split(strtoupper($secret)) as $char) {
            $pos=strpos($alphabet,$char);
            if ($pos===false) { continue; }
            $value=($value<<5)|$pos; $bits+=5;
            if ($bits>=8) { $output.=chr(($value>>($bits-8))&0xff); $bits-=8; }
        }
        return $output;
    }
}
