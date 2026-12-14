# pslms_certificate — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Regra de conclusao de curso, certificado, verificacao publica e PDF protegido.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Certificate\Domain\Port\CertificateRepositoryInterface`
- `Pslms\Certificate\Domain\Port\AuditLoggerInterface`
- `Pslms\Certificate\Domain\Port\EventRecorderInterface`
- `Pslms\Certificate\Domain\CompletionEvaluator`
- `Pslms\Certificate\Domain\CertificatePdfGenerator`
- `Pslms\Certificate\Domain\CertificateService`
- `Pslms\Certificate\Infrastructure\Doctrine\DoctrineCertificateRepository`
- `Pslms\Certificate\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Certificate\Infrastructure\Doctrine\DoctrineEventRecorder`
- `Pslms\Certificate\Controller\Admin\CertificateAdminController`
- `Pslms\Certificate\Command\RecalculateCompletionCommand`

## Rotas

- `/pslms/certificates`
- `/pslms/certificates/rules`
- `/pslms/certificates/templates`
- `/pslms/certificates/recalculate`
- `/pslms/certificates/issue`
- `/pslms/certificates/{id}/revoke`
- `/pslms/certificates/{id}/reissue`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_activity_completion`
- `pslms_audit_log`
- `pslms_certificate`
- `pslms_certificate_admin_index`
- `pslms_certificate_course_status`
- `pslms_certificate_download`
- `pslms_certificate_mine`
- `pslms_certificate_template`
- `pslms_certificate_verify`
- `pslms_completion_rule`
- `pslms_core`
- `pslms_course`
- `pslms_course_completion`
- `pslms_enrolment`
- `pslms_grade_category`
- `pslms_grade_grade`
- `pslms_grade_item`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_media_progress`
- `pslms_outbox_event`
- `pslms_quiz`
- `pslms_quiz_attempt`

## Testes

- `CertificateServiceTest.php`
