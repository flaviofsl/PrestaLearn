<?php
declare(strict_types=1);
namespace Pslms\Media\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class MediaInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_media_item` (`id_pslms_media_item` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `section_id` INT UNSIGNED NOT NULL DEFAULT 0, `activity_id` INT UNSIGNED NULL, `title` VARCHAR(255) NOT NULL, `kind` VARCHAR(16) NOT NULL DEFAULT 'video', `source_type` VARCHAR(16) NOT NULL DEFAULT 'url', `file_id` INT UNSIGNED NULL, `source_url` VARCHAR(2048) NULL, `poster_url` VARCHAR(2048) NULL, `duration_seconds` INT UNSIGNED NOT NULL DEFAULT 0, `completion_percent` DECIMAL(5,2) NOT NULL DEFAULT 90, `visible` TINYINT(1) NOT NULL DEFAULT 1, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_media_item`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_media_caption` (`id_pslms_media_caption` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `media_id` INT UNSIGNED NOT NULL, `language` VARCHAR(16) NOT NULL, `label` VARCHAR(128) NOT NULL, `vtt_url` VARCHAR(2048) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_media_caption`), KEY `idx_shop_media` (`id_shop`,`media_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_media_progress` (`id_pslms_media_progress` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `media_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `position_seconds` DECIMAL(10,2) NOT NULL DEFAULT 0, `max_position_seconds` DECIMAL(10,2) NOT NULL DEFAULT 0, `duration_seconds` DECIMAL(10,2) NOT NULL DEFAULT 0, `percent` DECIMAL(7,4) NOT NULL DEFAULT 0, `completed` TINYINT(1) NOT NULL DEFAULT 0, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_media_progress`), UNIQUE KEY `uniq_shop_media_customer` (`id_shop`,`media_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
