<?php
declare(strict_types=1);
namespace Pslms\Grade\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class GradeInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_category` (`id_pslms_grade_category` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `title` VARCHAR(255) NOT NULL, `aggregation` VARCHAR(32) NOT NULL DEFAULT 'weighted_mean', `weight` DECIMAL(10,2) NOT NULL DEFAULT 1, `position` INT NOT NULL DEFAULT 0, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_category`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_item` (`id_pslms_grade_item` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `category_id` INT UNSIGNED NOT NULL DEFAULT 0, `activity_id` INT UNSIGNED NULL, `source_type` VARCHAR(32) NOT NULL DEFAULT 'manual', `title` VARCHAR(255) NOT NULL, `max_grade` DECIMAL(10,2) NOT NULL DEFAULT 100, `weight` DECIMAL(10,2) NOT NULL DEFAULT 1, `visible` TINYINT(1) NOT NULL DEFAULT 1, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_item`), UNIQUE KEY `uniq_shop_activity_source` (`id_shop`,`activity_id`,`source_type`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_grade` (`id_pslms_grade_grade` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `item_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `grade` DECIMAL(10,2) NOT NULL, `feedback` TEXT NULL, `source` VARCHAR(32) NOT NULL DEFAULT 'manual', `overridden` TINYINT(1) NOT NULL DEFAULT 0, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_grade`), UNIQUE KEY `uniq_shop_item_customer` (`id_shop`,`item_id`,`customer_id`), KEY `idx_shop_course_customer` (`id_shop`,`course_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_letter` (`id_pslms_grade_letter` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `letter` VARCHAR(16) NOT NULL, `min_percent` DECIMAL(5,2) NOT NULL, PRIMARY KEY (`id_pslms_grade_letter`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_rubric` (`id_pslms_grade_rubric` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `title` VARCHAR(255) NOT NULL, `kind` VARCHAR(16) NOT NULL, `criteria_json` LONGTEXT NOT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_rubric`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_grade_rubric_grading` (`id_pslms_grade_rubric_grading` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `rubric_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `item_id` INT UNSIGNED NULL, `activity_id` INT UNSIGNED NULL, `selections_json` LONGTEXT NOT NULL, `result_json` LONGTEXT NOT NULL, `points` DECIMAL(10,2) NOT NULL, `max_points` DECIMAL(10,2) NOT NULL, `percent` DECIMAL(10,4) NOT NULL, `feedback` TEXT NULL, `actor_id` INT UNSIGNED NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_rubric_grading`), KEY `idx_shop_course_customer` (`id_shop`,`course_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
