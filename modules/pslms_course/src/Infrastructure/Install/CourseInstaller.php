<?php
declare(strict_types=1);
namespace Pslms\Course\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class CourseInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course` (`id_pslms_course` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `code` VARCHAR(128) NOT NULL, `slug` VARCHAR(255) NOT NULL, `title` VARCHAR(255) NOT NULL, `summary` TEXT NULL, `format` VARCHAR(32) NOT NULL DEFAULT 'topics', `visible` TINYINT(1) NOT NULL DEFAULT 1, `start_at` DATETIME NULL, `end_at` DATETIME NULL, `workload_minutes` INT UNSIGNED NULL, `access_days` INT UNSIGNED NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_course`), UNIQUE KEY `uniq_shop_code` (`id_shop`,`code`), UNIQUE KEY `uniq_shop_slug` (`id_shop`,`slug`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_section` (`id_pslms_course_section` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `title` VARCHAR(255) NOT NULL, `summary` TEXT NULL, `position` INT NOT NULL DEFAULT 0, `visible` TINYINT(1) NOT NULL DEFAULT 1, `available_from` DATETIME NULL, PRIMARY KEY (`id_pslms_course_section`), KEY `idx_shop_course_position` (`id_shop`,`course_id`,`position`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_product` (`id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `product_id` INT UNSIGNED NOT NULL, `product_attribute_id` INT UNSIGNED NOT NULL DEFAULT 0, `position` INT NOT NULL DEFAULT 0, PRIMARY KEY (`id_shop`,`course_id`,`product_id`,`product_attribute_id`), KEY `idx_shop_product` (`id_shop`,`product_id`,`product_attribute_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_category` (`id_pslms_course_category` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `parent_id` INT UNSIGNED NOT NULL DEFAULT 0, `title` VARCHAR(255) NOT NULL, `slug` VARCHAR(255) NOT NULL, `position` INT NOT NULL DEFAULT 0, `visible` TINYINT(1) NOT NULL DEFAULT 1, PRIMARY KEY (`id_pslms_course_category`), UNIQUE KEY `uniq_shop_slug` (`id_shop`,`slug`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_category_link` (`id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `category_id` INT UNSIGNED NOT NULL, PRIMARY KEY (`id_shop`,`course_id`,`category_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_course_prerequisite` (`id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `prerequisite_course_id` INT UNSIGNED NOT NULL, PRIMARY KEY (`id_shop`,`course_id`,`prerequisite_course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
