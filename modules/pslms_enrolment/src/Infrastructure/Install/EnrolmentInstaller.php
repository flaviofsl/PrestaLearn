<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class EnrolmentInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_enrolment` (`id_pslms_enrolment` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `method` VARCHAR(32) NOT NULL, `status` VARCHAR(32) NOT NULL, `source_type` VARCHAR(64) NOT NULL DEFAULT '', `source_id` VARCHAR(128) NOT NULL DEFAULT '', `order_id` INT UNSIGNED NULL, `order_detail_id` INT UNSIGNED NULL, `starts_at` DATETIME NULL, `ends_at` DATETIME NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_enrolment`), UNIQUE KEY `uniq_idempotency` (`id_shop`,`course_id`,`customer_id`,`method`,`source_type`,`source_id`), KEY `idx_shop_customer_status` (`id_shop`,`customer_id`,`status`), KEY `idx_shop_course_status` (`id_shop`,`course_id`,`status`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_cohort` (`id_pslms_cohort` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `code` VARCHAR(128) NOT NULL, `title` VARCHAR(255) NOT NULL, `visible` TINYINT(1) NOT NULL DEFAULT 1, PRIMARY KEY (`id_pslms_cohort`), UNIQUE KEY `uniq_shop_code` (`id_shop`,`code`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_cohort_member` (`id_shop` INT UNSIGNED NOT NULL, `cohort_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, PRIMARY KEY (`id_shop`,`cohort_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_cohort_course` (`id_shop` INT UNSIGNED NOT NULL, `cohort_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `access_days` INT UNSIGNED NULL, PRIMARY KEY (`id_shop`,`cohort_id`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_enrolment_key` (`id_pslms_enrolment_key` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `key_hash` VARCHAR(255) NOT NULL, `max_uses` INT UNSIGNED NULL, `used_count` INT UNSIGNED NOT NULL DEFAULT 0, `expires_at` DATETIME NULL, PRIMARY KEY (`id_pslms_enrolment_key`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
