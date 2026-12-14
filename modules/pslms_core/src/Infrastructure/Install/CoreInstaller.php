<?php
declare(strict_types=1);
namespace Pslms\Core\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
/** Instalacao e borda PrestaShop. Dominio nao usa Db nem ObjectModel. */
final class CoreInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) {
            try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; }
        }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p = _DB_PREFIX_;
        $e = _MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_setting` (`id_shop` INT UNSIGNED NOT NULL, `name` VARCHAR(128) NOT NULL, `value` TEXT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`name`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_custom_field` (`id_pslms_custom_field` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `entity_type` VARCHAR(64) NOT NULL, `code` VARCHAR(128) NOT NULL, `type` VARCHAR(32) NOT NULL, `label` VARCHAR(255) NOT NULL, `required` TINYINT(1) NOT NULL DEFAULT 0, `position` INT NOT NULL DEFAULT 0, `options_json` TEXT NULL, PRIMARY KEY (`id_pslms_custom_field`), UNIQUE KEY `uniq_shop_entity_code` (`id_shop`,`entity_type`,`code`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_custom_field_value` (`id_pslms_custom_field_value` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `field_id` INT UNSIGNED NOT NULL, `entity_id` INT UNSIGNED NOT NULL, `value_text` TEXT NULL, `value_number` DECIMAL(20,6) NULL, `value_date` DATE NULL, PRIMARY KEY (`id_pslms_custom_field_value`), KEY `idx_shop_field_entity` (`id_shop`,`field_id`,`entity_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_availability_rule` (`id_pslms_availability_rule` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `entity_type` VARCHAR(64) NOT NULL, `entity_id` INT UNSIGNED NOT NULL, `rule_type` VARCHAR(64) NOT NULL, `operator` VARCHAR(16) NOT NULL DEFAULT 'AND', `payload_json` TEXT NULL, `position` INT NOT NULL DEFAULT 0, PRIMARY KEY (`id_pslms_availability_rule`), KEY `idx_shop_entity` (`id_shop`,`entity_type`,`entity_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_audit_log` (`id_pslms_audit_log` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `actor_type` VARCHAR(64) NOT NULL, `actor_id` INT UNSIGNED NULL, `action` VARCHAR(128) NOT NULL, `entity_type` VARCHAR(64) NOT NULL, `entity_id` INT UNSIGNED NULL, `payload_json` TEXT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_audit_log`), KEY `idx_shop_entity_created` (`id_shop`,`entity_type`,`entity_id`,`created_at`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_outbox_event` (`id_pslms_outbox_event` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `event_name` VARCHAR(128) NOT NULL, `payload_json` TEXT NOT NULL, `occurred_at` DATETIME NOT NULL, `processed_at` DATETIME NULL, PRIMARY KEY (`id_pslms_outbox_event`), KEY `idx_unprocessed` (`processed_at`,`occurred_at`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
