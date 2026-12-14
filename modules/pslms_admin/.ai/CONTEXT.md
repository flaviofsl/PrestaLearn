# pslms_admin — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Dashboard operacional, busca global, relatorio CSV, saude, privacidade, backup e ferramenta.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Admin\Domain\Port\AdminRepositoryInterface`
- `Pslms\Admin\Domain\Port\AuditLoggerInterface`
- `Pslms\Admin\Domain\DataFormatExporter`
- `Pslms\Admin\Domain\PolicyMfaService`
- `Pslms\Admin\Domain\AdminToolsService`
- `Pslms\Admin\Domain\AdminDashboardService`
- `Pslms\Admin\Domain\AdminReportService`
- `Pslms\Admin\Infrastructure\Doctrine\DoctrineAdminRepository`
- `Pslms\Admin\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Admin\Controller\Admin\DashboardAdminController`
- `Pslms\Admin\Controller\Admin\ToolsAdminController`

## Rotas

- `/pslms/admin`
- `/pslms/admin/search`
- `/pslms/admin/reports/{report}`
- `/pslms/admin/tasks/{task}`
- `/pslms/admin/tools`
- `/pslms/admin/tools/privacy/{customerId}/export`
- `/pslms/admin/tools/privacy/{customerId}/anonymize`
- `/pslms/admin/tools/courses/{courseId}/backup`
- `/pslms/admin/tools/recycle`
- `/pslms/admin/tools/import-enrolments`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_activity_completion`
- `pslms_admin`
- `pslms_admin_dashboard`
- `pslms_admin_tools`
- `pslms_audit_log`
- `pslms_badge_award`
- `pslms_certificate`
- `pslms_competency_rating`
- `pslms_completion_rule`
- `pslms_core`
- `pslms_course`
- `pslms_course_completion`
- `pslms_course_section`
- `pslms_enrolment`
- `pslms_file`
- `pslms_files`
- `pslms_grade_category`
- `pslms_grade_grade`
- `pslms_grade_item`
- `pslms_identity_profile`
- `pslms_identity_role`
- `pslms_internal_message`
- `pslms_media_item`
- `pslms_media_progress`
- `pslms_notification`
- `pslms_outbox_event`
- `pslms_package`
- `pslms_policy`
- `pslms_policy_acceptance`
- `pslms_qbank_question`
- `pslms_quiz`
- `pslms_quiz_attempt`
- `pslms_setting`

## Testes

- `AdminReportServiceTest.php`
