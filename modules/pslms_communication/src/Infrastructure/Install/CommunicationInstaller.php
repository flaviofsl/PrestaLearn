<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class CommunicationInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_notification_template` (`id_pslms_notification_template` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `event_name` VARCHAR(128) NOT NULL, `channel` VARCHAR(16) NOT NULL, `subject` VARCHAR(255) NOT NULL, `body` LONGTEXT NOT NULL, `essential` TINYINT(1) NOT NULL DEFAULT 0, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_notification_template`), UNIQUE KEY `uniq_shop_event_channel` (`id_shop`,`event_name`,`channel`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_notification` (`id_pslms_notification` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `event_name` VARCHAR(128) NOT NULL, `channel` VARCHAR(16) NOT NULL, `subject` VARCHAR(255) NOT NULL, `body` LONGTEXT NOT NULL, `dedupe_key` CHAR(64) NOT NULL, `status` VARCHAR(16) NOT NULL DEFAULT 'pending', `attempts` INT UNSIGNED NOT NULL DEFAULT 0, `scheduled_at` DATETIME NULL, `sent_at` DATETIME NULL, `last_error` TEXT NULL, `payload_json` LONGTEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_notification`), UNIQUE KEY `uniq_dedupe` (`dedupe_key`), KEY `idx_shop_status` (`id_shop`,`status`,`scheduled_at`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_notification_preference` (`id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `channel` VARCHAR(16) NOT NULL, `enabled` TINYINT(1) NOT NULL DEFAULT 1, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`customer_id`,`channel`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_internal_message` (`id_pslms_internal_message` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `subject` VARCHAR(255) NOT NULL, `body` LONGTEXT NOT NULL, `read_at` DATETIME NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_internal_message`), KEY `idx_shop_customer` (`id_shop`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
