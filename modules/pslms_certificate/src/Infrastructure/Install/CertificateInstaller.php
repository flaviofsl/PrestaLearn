<?php
declare(strict_types=1);
namespace Pslms\Certificate\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class CertificateInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_completion_rule` (`id_pslms_completion_rule` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `activity_percent` DECIMAL(5,2) NOT NULL DEFAULT 100, `min_grade_percent` DECIMAL(5,2) NULL, `min_days` INT UNSIGNED NOT NULL DEFAULT 0, `manual_approval` TINYINT(1) NOT NULL DEFAULT 0, `student_can_complete` TINYINT(1) NOT NULL DEFAULT 0, `auto_issue` TINYINT(1) NOT NULL DEFAULT 1, `required_activity_ids_json` TEXT NULL, `required_quiz_ids_json` TEXT NULL, `required_media_ids_json` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_completion_rule`), UNIQUE KEY `uniq_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_completion` (`id_pslms_course_completion` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `enrolment_id` INT UNSIGNED NULL, `completed_at` DATETIME NOT NULL, `activity_percent` DECIMAL(7,4) NOT NULL DEFAULT 0, `grade_percent` DECIMAL(7,4) NULL, `rule_json` TEXT NULL, `origin` VARCHAR(64) NOT NULL DEFAULT 'recalculate', `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_course_completion`), UNIQUE KEY `uniq_shop_course_customer` (`id_shop`,`course_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_certificate_template` (`id_pslms_certificate_template` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NULL, `name` VARCHAR(128) NOT NULL, `html` LONGTEXT NOT NULL, `version` INT UNSIGNED NOT NULL DEFAULT 1, `active` TINYINT(1) NOT NULL DEFAULT 1, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_certificate_template`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_certificate` (`id_pslms_certificate` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `completion_id` BIGINT UNSIGNED NOT NULL, `public_code` VARCHAR(64) NOT NULL, `student_name` VARCHAR(255) NOT NULL, `course_title` VARCHAR(255) NOT NULL, `workload_minutes` INT UNSIGNED NULL, `completed_at` DATETIME NOT NULL, `issued_at` DATETIME NOT NULL, `grade_percent` DECIMAL(7,4) NULL, `template_id` INT UNSIGNED NULL, `template_version` INT UNSIGNED NOT NULL DEFAULT 1, `status` VARCHAR(16) NOT NULL DEFAULT 'issued', `revoke_reason` TEXT NULL, `replaced_by_id` BIGINT UNSIGNED NULL, `pdf_hash` CHAR(64) NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_certificate`), UNIQUE KEY `uniq_public_code` (`public_code`), KEY `idx_shop_customer` (`id_shop`,`customer_id`), KEY `idx_completion` (`completion_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
