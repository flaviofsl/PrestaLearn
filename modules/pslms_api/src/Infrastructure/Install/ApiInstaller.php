<?php
declare(strict_types=1);
namespace Pslms\Api\Infrastructure\Install;
final class ApiInstaller {
    public function install(): bool {
        foreach ($this->statements() as $sql) { if (!\Db::getInstance()->execute($sql)) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_api_token` (`id_pslms_api_token` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `name` VARCHAR(128) NOT NULL, `token_hash` CHAR(64) NOT NULL, `scopes_json` TEXT NOT NULL, `rate_limit_per_minute` INT UNSIGNED NOT NULL DEFAULT 120, `allowed_ips` VARCHAR(512) NULL, `last_used_at` DATETIME NULL, `revoked_at` DATETIME NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_api_token`), UNIQUE KEY `uniq_token_hash` (`token_hash`), KEY `idx_shop` (`id_shop`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_api_request_log` (`id_pslms_api_request_log` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `token_id` INT UNSIGNED NULL, `method` VARCHAR(10) NOT NULL, `route` VARCHAR(255) NOT NULL, `status` INT UNSIGNED NOT NULL, `duration_ms` INT UNSIGNED NOT NULL DEFAULT 0, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_api_request_log`), KEY `idx_token_created` (`token_id`,`created_at`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_api_idempotency` (`id_pslms_api_idempotency` BIGINT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `token_id` INT UNSIGNED NOT NULL, `idempotency_key` VARCHAR(128) NOT NULL, `body_hash` CHAR(64) NOT NULL, `status` INT UNSIGNED NOT NULL, `response_json` LONGTEXT NULL, `expires_at` DATETIME NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_api_idempotency`), UNIQUE KEY `uniq_token_key` (`token_id`,`idempotency_key`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
