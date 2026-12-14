# pslms_api — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

API REST versionada com token por escopo, escrita idempotente e webhook assinado.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Api\Domain\Port\ApiRepositoryInterface`
- `Pslms\Api\Domain\Port\AuditLoggerInterface`
- `Pslms\Api\Domain\ApiTokenService`
- `Pslms\Api\Domain\ApiReadService`
- `Pslms\Api\Domain\ApiWriteService`
- `Pslms\Api\Domain\Port\WebhookRepositoryInterface`
- `Pslms\Api\Domain\Port\WebhookHttpClientInterface`
- `Pslms\Api\Domain\WebhookSecretCipher`
- `Pslms\Api\Domain\WebhookSigner`
- `Pslms\Api\Domain\WebhookService`
- `Pslms\Api\Infrastructure\Doctrine\DoctrineWebhookRepository`
- `Pslms\Api\Infrastructure\Http\StreamWebhookHttpClient`
- `Pslms\Api\Infrastructure\Doctrine\DoctrineApiRepository`
- `Pslms\Api\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Api\Controller\Api\ReadApiController`
- `Pslms\Api\Controller\Api\WriteApiController`
- `Pslms\Api\Controller\Admin\WebhookAdminController`
- `Pslms\Api\Command\DispatchWebhooksCommand`
- `Pslms\Api\Controller\Admin\ApiTokenAdminController`

## Rotas

- `/api/pslms/v1/courses`
- `/api/pslms/v1/courses/{id}`
- `/api/pslms/v1/courses/{id}/activities`
- `/api/pslms/v1/courses/{id}/enrolments`
- `/api/pslms/v1/courses/{id}/media-progress`
- `/api/pslms/v1/students/{customerId}`
- `/api/pslms/v1/students/{customerId}/enrolments`
- `/api/pslms/v1/students/{customerId}/progress`
- `/api/pslms/v1/students/{customerId}/grades`
- `/api/pslms/v1/reports/summary`
- `/pslms/api/tokens`
- `/pslms/api/tokens`
- `/pslms/api/tokens/{id}/revoke`
- `/api/pslms/v1/enrolments`
- `/api/pslms/v1/enrolments/{id}/suspend`
- `/api/pslms/v1/enrolments/{id}/cancel`
- `/api/pslms/v1/notifications`
- `/api/pslms/v1/students/{customerId}/roles`
- `/api/pslms/v1/students/{customerId}/certificates`
- `/pslms/api/webhooks`
- `/pslms/api/webhooks`
- `/pslms/api/webhooks/{id}/test`
- `/pslms/api/webhooks/{id}/deactivate`
- `/pslms/api/webhooks/dispatch`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_activity_completion`
- `pslms_api`
- `pslms_api_admin_tokens`
- `pslms_api_admin_webhooks`
- `pslms_api_idempotency`
- `pslms_api_request_log`
- `pslms_api_token`
- `pslms_audit_log`
- `pslms_certificate`
- `pslms_core`
- `pslms_course`
- `pslms_course_product`
- `pslms_course_section`
- `pslms_created_api_token`
- `pslms_created_webhook_secret`
- `pslms_enrolment`
- `pslms_grade_grade`
- `pslms_grade_item`
- `pslms_identity_profile`
- `pslms_identity_role`
- `pslms_media_progress`
- `pslms_notification`
- `pslms_notification_preference`
- `pslms_outbox_event`
- `pslms_webhook_delivery`
- `pslms_webhook_endpoint`

## Testes

- `ApiTokenServiceTest.php`
- `ApiWriteServiceTest.php`
- `WebhookServiceTest.php`
