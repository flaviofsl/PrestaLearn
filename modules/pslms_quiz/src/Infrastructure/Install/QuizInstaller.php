<?php
declare(strict_types=1);
namespace Pslms\Quiz\Infrastructure\Install;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception as DbalException;
final class QuizInstaller {
    public function __construct(private readonly Connection $connection) {}
    public function install(): bool {
        foreach ($this->statements() as $sql) { try { $this->connection->executeStatement($sql); } catch (DbalException) { return false; } }
        return true;
    }
    /** @return string[] */
    private function statements(): array {
        $p=_DB_PREFIX_; $e=_MYSQL_ENGINE_;
        return [
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_qbank_category` (`id_pslms_qbank_category` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `title` VARCHAR(255) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_qbank_category`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_qbank_question` (`id_pslms_qbank_question` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `category_id` INT UNSIGNED NOT NULL DEFAULT 0, `type` VARCHAR(32) NOT NULL, `title` VARCHAR(255) NOT NULL, `question_text` LONGTEXT NOT NULL, `options_json` LONGTEXT NULL, `correct_json` LONGTEXT NULL, `default_mark` DECIMAL(10,2) NOT NULL DEFAULT 1, `feedback` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_qbank_question`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_quiz` (`id_pslms_quiz` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `section_id` INT UNSIGNED NOT NULL DEFAULT 0, `title` VARCHAR(255) NOT NULL, `intro` TEXT NULL, `time_limit_minutes` INT UNSIGNED NOT NULL DEFAULT 0, `max_attempts` INT UNSIGNED NOT NULL DEFAULT 0, `pass_percent` DECIMAL(5,2) NOT NULL DEFAULT 50, `grade_method` VARCHAR(16) NOT NULL DEFAULT 'highest', `shuffle_questions` TINYINT(1) NOT NULL DEFAULT 0, `visible` TINYINT(1) NOT NULL DEFAULT 1, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_quiz`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_quiz_question` (`id_shop` INT UNSIGNED NOT NULL, `quiz_id` INT UNSIGNED NOT NULL, `question_id` INT UNSIGNED NOT NULL, `position` INT NOT NULL DEFAULT 0, `mark` DECIMAL(10,2) NOT NULL DEFAULT 1, PRIMARY KEY (`id_shop`,`quiz_id`,`question_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_quiz_attempt` (`id_pslms_quiz_attempt` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `quiz_id` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `attempt_number` INT UNSIGNED NOT NULL DEFAULT 1, `status` VARCHAR(32) NOT NULL DEFAULT 'in_progress', `started_at` DATETIME NULL, `submitted_at` DATETIME NULL, `grade` DECIMAL(10,2) NOT NULL DEFAULT 0, `max_grade` DECIMAL(10,2) NOT NULL DEFAULT 0, `percent` DECIMAL(7,4) NOT NULL DEFAULT 0, `question_order_json` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_quiz_attempt`), KEY `idx_shop_quiz_customer` (`id_shop`,`quiz_id`,`customer_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_quiz_answer` (`id_pslms_quiz_answer` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `attempt_id` INT UNSIGNED NOT NULL, `question_id` INT UNSIGNED NOT NULL, `answer_json` LONGTEXT NULL, `mark_awarded` DECIMAL(10,2) NOT NULL DEFAULT 0, `graded` TINYINT(1) NOT NULL DEFAULT 1, `feedback` TEXT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_quiz_answer`), UNIQUE KEY `uniq_shop_attempt_question` (`id_shop`,`attempt_id`,`question_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_qbank_tag` (`id_pslms_qbank_tag` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `question_id` INT UNSIGNED NOT NULL, `tag` VARCHAR(128) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_qbank_tag`), UNIQUE KEY `uniq_shop_question_tag` (`id_shop`,`question_id`,`tag`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_qbank_comment` (`id_pslms_qbank_comment` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `question_id` INT UNSIGNED NOT NULL, `actor_id` INT UNSIGNED NULL, `comment` TEXT NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_qbank_comment`), KEY `idx_shop_question` (`id_shop`,`question_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS `{$p}pslms_qbank_history` (`id_pslms_qbank_history` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `question_id` INT UNSIGNED NOT NULL, `actor_id` INT UNSIGNED NULL, `action` VARCHAR(64) NOT NULL, `snapshot_json` LONGTEXT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_qbank_history`), KEY `idx_shop_question` (`id_shop`,`question_id`)) ENGINE={$e} DEFAULT CHARSET=utf8mb4",
        ];
    }
}
