# pslms_grade — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Livro de notas, categoria, item, agregacao, rubrica, outcome, importacao e exportacao.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Grade\Domain\Port\GradeRepositoryInterface`
- `Pslms\Grade\Domain\Port\ActivityGradeSourceInterface`
- `Pslms\Grade\Domain\Port\AccessCheckerInterface`
- `Pslms\Grade\Domain\Port\AuditLoggerInterface`
- `Pslms\Grade\Domain\Port\RubricRepositoryInterface`
- `Pslms\Grade\Infrastructure\Doctrine\DoctrineRubricRepository`
- `Pslms\Grade\Domain\RubricGradingService`
- `Pslms\Grade\Domain\AggregationCalculator`
- `Pslms\Grade\Domain\GradebookReportService`
- `Pslms\Grade\Domain\GradeExportService`
- `Pslms\Grade\Domain\GradeImportService`
- `Pslms\Grade\Domain\LatePenaltyCalculator`
- `Pslms\Grade\Domain\GradebookService`
- `Pslms\Grade\Domain\GradeSyncService`
- `Pslms\Grade\Infrastructure\Doctrine\DoctrineGradeRepository`
- `Pslms\Grade\Infrastructure\Doctrine\DoctrineActivityGradeSource`
- `Pslms\Grade\Infrastructure\Doctrine\DoctrineAccessChecker`
- `Pslms\Grade\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Grade\Controller\Admin\GradeAdminController`
- `Pslms\Grade\Controller\Admin\RubricAdminController`
- `Pslms\Grade\Command\SyncGradesCommand`

## Rotas

- `/pslms/grades`
- `/pslms/grade-categories`
- `/pslms/grade-items`
- `/pslms/grade-items/{id}/grades`
- `/pslms/grades/sync`
- `/pslms/rubrics`
- `/pslms/rubrics`
- `/pslms/rubrics/{id}/grade`
- `/pslms/grades/export`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_assign_submission`
- `pslms_audit_log`
- `pslms_core`
- `pslms_course`
- `pslms_enrolment`
- `pslms_grade`
- `pslms_grade_admin_index`
- `pslms_grade_admin_rubrics`
- `pslms_grade_category`
- `pslms_grade_grade`
- `pslms_grade_item`
- `pslms_grade_letter`
- `pslms_grade_outcome`
- `pslms_grade_outcome_rating`
- `pslms_grade_report`
- `pslms_grade_rubric`
- `pslms_grade_rubric_grading`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_quiz`
- `pslms_quiz_attempt`
- `pslms_workshop_assessment`
- `pslms_workshop_submission`

## Testes

- `AggregationCalculatorTest.php`
- `GradeExtrasTest.php`
- `GradeSyncServiceTest.php`
