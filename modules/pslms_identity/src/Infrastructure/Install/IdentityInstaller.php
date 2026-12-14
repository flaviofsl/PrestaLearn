<?php
declare(strict_types=1);
namespace Pslms\Identity\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class IdentityInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) {
            try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; }
        }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p = _DB_PREFIX_; $e = _MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_identity_profile` (`id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `display_name` VARCHAR(255) NOT NULL, `bio` TEXT NULL, `timezone` VARCHAR(64) NOT NULL DEFAULT 'America/Sao_Paulo', `locale` VARCHAR(16) NOT NULL DEFAULT 'pt-BR', `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_identity_external` (`id_pslms_identity_external` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `provider` VARCHAR(32) NOT NULL, `external_id` VARCHAR(255) NOT NULL, `email_at_link` VARCHAR(255) NOT NULL DEFAULT '', `linked_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_identity_external`), UNIQUE KEY `uniq_shop_provider_external` (`id_shop`,`provider`,`external_id`), UNIQUE KEY `uniq_shop_customer_provider` (`id_shop`,`customer_id`,`provider`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_identity_role` (`id_pslms_identity_role` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `role` VARCHAR(32) NOT NULL, `course_id` INT UNSIGNED NOT NULL DEFAULT 0, `granted_by` INT UNSIGNED NULL, `granted_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_identity_role`), UNIQUE KEY `uniq_shop_customer_role_course` (`id_shop`,`customer_id`,`role`,`course_id`), KEY `idx_shop_course_role` (`id_shop`,`course_id`,`role`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
