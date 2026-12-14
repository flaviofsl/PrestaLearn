# pslms_enrolment — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Matricula por pedido pago, manual, autoinscricao, coorte, meta, categoria e fonte externa.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface`
- `Pslms\Enrolment\Domain\Port\CohortRepositoryInterface`
- `Pslms\Enrolment\Domain\Port\CourseCatalogInterface`
- `Pslms\Enrolment\Domain\Port\OrderReaderInterface`
- `Pslms\Enrolment\Domain\Port\AuditLoggerInterface`
- `Pslms\Enrolment\Domain\Port\EventRecorderInterface`
- `Pslms\Enrolment\Domain\EnrolmentService`
- `Pslms\Enrolment\Application\EnrolFromOrderHandler`
- `Pslms\Enrolment\Application\ManualEnrolHandler`
- `Pslms\Enrolment\Application\SelfEnrolHandler`
- `Pslms\Enrolment\Application\CohortEnrolHandler`
- `Pslms\Enrolment\Application\MetaEnrolHandler`
- `Pslms\Enrolment\Application\SuspendEnrolmentHandler`
- `Pslms\Enrolment\Application\CancelEnrolmentHandler`
- `Pslms\Enrolment\Application\ExpireEnrolmentsHandler`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineEnrolmentRepository`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineCohortRepository`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineCourseCatalog`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineOrderReader`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Enrolment\Infrastructure\Doctrine\DoctrineEventRecorder`
- `Pslms\Enrolment\Controller\Admin\EnrolmentAdminController`
- `Pslms\Enrolment\Controller\Admin\CohortAdminController`
- `Pslms\Enrolment\Command\ExpireEnrolmentsCommand`
- `Pslms\Enrolment\Domain\ExternalEnrolmentService`

## Rotas

- `/pslms/enrolments`
- `/pslms/enrolments/manual`
- `/pslms/enrolments/reprocess-order`
- `/pslms/enrolments/{id}/suspend`
- `/pslms/enrolments/{id}/cancel`
- `/pslms/cohorts`
- `/pslms/cohorts`
- `/pslms/cohorts/{id}/members`
- `/pslms/cohorts/{id}/courses`

## Tabelas e contratos citados no codigo

- `pslms_audit_log`
- `pslms_cohort`
- `pslms_cohort_course`
- `pslms_cohort_member`
- `pslms_core`
- `pslms_course`
- `pslms_course_category_link`
- `pslms_course_product`
- `pslms_enrolment`
- `pslms_enrolment_admin_cohorts`
- `pslms_enrolment_admin_index`
- `pslms_enrolment_key`
- `pslms_enrolment_my_courses`
- `pslms_enrolment_self`
- `pslms_identity`
- `pslms_outbox_event`

## Testes

- `EnrolFromOrderHandlerTest.php`
- `EnrolmentAccessTest.php`
