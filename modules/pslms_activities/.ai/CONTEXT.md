# pslms_activities — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Motor unico de atividades Moodle, conclusao, resposta do aluno e correcao de tarefa/workshop.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Activities\Domain\Port\ActivityRepositoryInterface`
- `Pslms\Activities\Domain\Port\AccessCheckerInterface`
- `Pslms\Activities\Domain\Port\AuditLoggerInterface`
- `Pslms\Activities\Domain\ActivityTypeRegistry`
- `Pslms\Activities\Domain\ActivityService`
- `Pslms\Activities\Domain\CompletionService`
- `Pslms\Activities\Domain\Port\Wave2RepositoryInterface`
- `Pslms\Activities\Domain\Wave2Service`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineWave2Repository`
- `Pslms\Activities\Domain\Port\Wave3RepositoryInterface`
- `Pslms\Activities\Domain\Wave3Service`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineWave3Repository`
- `Pslms\Activities\Domain\Port\Wave4RepositoryInterface`
- `Pslms\Activities\Domain\Wave4Service`
- `Pslms\Activities\Domain\LtiSigner`
- `Pslms\Activities\Domain\BigBlueButtonSigner`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineWave4Repository`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineActivityRepository`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineAccessChecker`
- `Pslms\Activities\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Activities\Controller\Admin\ActivityAdminController`
- `Pslms\Activities\Domain\ActivityDepthService`
- `Pslms\Activities\Domain\Lti13Service`

## Rotas

- `/pslms/activities`
- `/pslms/activities`
- `/pslms/activities/{id}/assign-submissions`
- `/pslms/activities/{id}/assign-submissions/{submissionId}/grade`
- `/pslms/activities/{id}/archive`

## Tabelas e contratos citados no codigo

- `pslms_activities`
- `pslms_activities_admin_assign_submissions`
- `pslms_activities_admin_index`
- `pslms_activities_complete`
- `pslms_activities_list`
- `pslms_activities_respond`
- `pslms_activities_view`
- `pslms_activity`
- `pslms_activity_completion`
- `pslms_assign_submission`
- `pslms_audit_log`
- `pslms_choice_response`
- `pslms_core`
- `pslms_course`
- `pslms_course_section`
- `pslms_data_entry`
- `pslms_enrolment`
- `pslms_external_tracking`
- `pslms_feedback_response`
- `pslms_file`
- `pslms_files`
- `pslms_forum_post`
- `pslms_forum_topic`
- `pslms_glossary_entry`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_media`
- `pslms_package`
- `pslms_repository`
- `pslms_wiki_page`
- `pslms_wiki_revision`
- `pslms_workshop_assessment`
- `pslms_workshop_submission`

## Testes

- `ActivityTypeRegistryTest.php`
- `CompletionServiceTest.php`
- `Wave2ServiceTest.php`
- `Wave3ServiceTest.php`
- `Wave4ServiceTest.php`
