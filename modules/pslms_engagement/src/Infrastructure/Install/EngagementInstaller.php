<?php
declare(strict_types=1);
namespace Pslms\Engagement\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class EngagementInstaller {
    public function __construct(private readonly Connection $connection) {}
    public static function install(): bool {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        $queries=[
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_calendar_event` (`id_pslms_calendar_event` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NULL, `customer_id` INT UNSIGNED NULL, `group_id` INT UNSIGNED NULL, `title` VARCHAR(255) NOT NULL, `description` TEXT NULL, `event_type` VARCHAR(32) NOT NULL DEFAULT 'course', `starts_at` DATETIME NOT NULL, `ends_at` DATETIME NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_calendar_event`), KEY `idx_shop_course_date` (`id_shop`,`course_id`,`starts_at`), KEY `idx_shop_customer_date` (`id_shop`,`customer_id`,`starts_at`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_group` (`id_pslms_course_group` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `grouping` VARCHAR(128) NULL, `title` VARCHAR(255) NOT NULL, `description` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_course_group`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_group_member` (`id_shop` INT UNSIGNED NOT NULL, `group_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`group_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_badge` (`id_pslms_badge` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NULL, `title` VARCHAR(255) NOT NULL, `description` TEXT NULL, `criteria_type` VARCHAR(32) NOT NULL DEFAULT 'manual', `criteria_value` VARCHAR(255) NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_badge`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_badge_award` (`id_pslms_badge_award` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `badge_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `evidence` TEXT NULL, `awarded_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_badge_award`), UNIQUE KEY `uniq_shop_badge_customer` (`id_shop`,`badge_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_competency` (`id_pslms_competency` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NULL, `parent_id` INT UNSIGNED NULL, `code` VARCHAR(64) NOT NULL, `title` VARCHAR(255) NOT NULL, `description` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_competency`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_competency_rating` (`id_pslms_competency_rating` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `competency_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `rating` VARCHAR(32) NOT NULL, `evidence` TEXT NULL, `actor_id` INT UNSIGNED NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_competency_rating`), UNIQUE KEY `uniq_shop_competency_customer` (`id_shop`,`competency_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
        foreach ($queries as $query) {
            try { $this->connection->executeStatement($query); } catch (DbalException) { return false; }
        }
        return true;
    }
}
