<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
use Doctrine\DBAL\Connection;
/**
 * Verifica tabelas LMS pslms_* e cria as que faltam executando os instaladores idempotentes.
 * Nao cria tabela do Moodle: sem retrocompatibilidade, a base e PrestaShop + tabelas pslms_*.
 */
final class SchemaCheckService {
    public const EXPECTED_TABLES=["pslms_activity", "pslms_activity_completion", "pslms_api_idempotency", "pslms_api_request_log", "pslms_api_token", "pslms_assign_submission", "pslms_audit_log", "pslms_availability_rule", "pslms_badge", "pslms_badge_award", "pslms_calendar_event", "pslms_certificate", "pslms_certificate_template", "pslms_choice_response", "pslms_cohort", "pslms_cohort_course", "pslms_cohort_member", "pslms_competency", "pslms_competency_rating", "pslms_completion_rule", "pslms_course", "pslms_course_category", "pslms_course_category_link", "pslms_course_completion", "pslms_course_group", "pslms_course_group_member", "pslms_course_prerequisite", "pslms_course_product", "pslms_course_section", "pslms_custom_field", "pslms_custom_field_value", "pslms_data_entry", "pslms_enrolment", "pslms_enrolment_key", "pslms_external_tracking", "pslms_feedback_response", "pslms_file", "pslms_file_usage", "pslms_forum_post", "pslms_forum_topic", "pslms_glossary_entry", "pslms_grade_category", "pslms_grade_grade", "pslms_grade_item", "pslms_grade_letter", "pslms_grade_rubric", "pslms_grade_rubric_grading", "pslms_identity_external", "pslms_identity_profile", "pslms_identity_role", "pslms_internal_message", "pslms_media_caption", "pslms_media_item", "pslms_media_progress", "pslms_notification", "pslms_notification_preference", "pslms_notification_template", "pslms_outbox_event", "pslms_package", "pslms_qbank_category", "pslms_qbank_comment", "pslms_qbank_history", "pslms_qbank_question", "pslms_qbank_tag", "pslms_quiz", "pslms_quiz_answer", "pslms_quiz_attempt", "pslms_quiz_question", "pslms_setting", "pslms_webhook_delivery", "pslms_webhook_endpoint", "pslms_wiki_page", "pslms_wiki_revision", "pslms_workshop_assessment", "pslms_workshop_submission"];
    public const INSTALLERS=["Pslms\\Activities\\Infrastructure\\Install\\ActivitiesInstaller", "Pslms\\Api\\Infrastructure\\Install\\ApiInstaller", "Pslms\\Certificate\\Infrastructure\\Install\\CertificateInstaller", "Pslms\\Communication\\Infrastructure\\Install\\CommunicationInstaller", "Pslms\\Core\\Infrastructure\\Install\\CoreInstaller", "Pslms\\Course\\Infrastructure\\Install\\CourseInstaller", "Pslms\\Engagement\\Infrastructure\\Install\\EngagementInstaller", "Pslms\\Enrolment\\Infrastructure\\Install\\EnrolmentInstaller", "Pslms\\Grade\\Infrastructure\\Install\\GradeInstaller", "Pslms\\Identity\\Infrastructure\\Install\\IdentityInstaller", "Pslms\\Media\\Infrastructure\\Install\\MediaInstaller", "Pslms\\Quiz\\Infrastructure\\Install\\QuizInstaller", "Pslms\\Repository\\Infrastructure\\Install\\RepositoryInstaller"];
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined("_DB_PREFIX_")?(string)_DB_PREFIX_:"ps_";
    }
    public function missingTables(): array {
        $existing=$this->connection->fetchFirstColumn(
            "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE :prefix",
            ["prefix"=>$this->prefix."pslms\_%"]
        );
        $existing=array_map(fn($t):string=>str_replace($this->prefix,"",(string)$t),$existing);
        return array_values(array_diff(self::EXPECTED_TABLES,$existing));
    }
    public function repair(): array {
        $before=$this->missingTables(); $ran=[];
        foreach (self::INSTALLERS as $installerClass) {
            if (!class_exists($installerClass)) { continue; }
            $installer=new $installerClass($this->connection);
            if ($installer->install()) { $ran[]=$installerClass; }
        }
        return ["missing_before"=>$before,"installers_run"=>$ran,"missing_after"=>$this->missingTables()];
    }
}
