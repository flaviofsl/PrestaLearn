<?php
declare(strict_types=1);
namespace Pslms\Repository\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class RepositoryInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_file` (`id_pslms_file` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL DEFAULT 0, `owner_customer_id` INT UNSIGNED NULL, `context` VARCHAR(32) NOT NULL DEFAULT 'general', `original_name` VARCHAR(255) NOT NULL, `stored_name` VARCHAR(255) NOT NULL, `mime_type` VARCHAR(128) NOT NULL, `size_bytes` BIGINT UNSIGNED NOT NULL DEFAULT 0, `sha256` CHAR(64) NOT NULL, `scan_status` VARCHAR(16) NOT NULL DEFAULT 'pending', `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_file`), KEY `idx_shop_course` (`id_shop`,`course_id`), KEY `idx_sha256` (`sha256`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_file_usage` (`id_shop` INT UNSIGNED NOT NULL, `file_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL DEFAULT 0, `activity_id` INT UNSIGNED NULL, `usage_type` VARCHAR(32) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`file_id`,`usage_type`,`activity_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_package` (`id_pslms_package` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `activity_id` INT UNSIGNED NULL, `file_id` INT UNSIGNED NOT NULL, `type` VARCHAR(16) NOT NULL, `launch_path` VARCHAR(1024) NOT NULL, `extracted_path` VARCHAR(1024) NOT NULL, `manifest_json` LONGTEXT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_package`), KEY `idx_shop_activity` (`id_shop`,`activity_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
