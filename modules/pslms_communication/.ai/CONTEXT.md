# pslms_communication — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Fila de notificacao, template, preferencia, mensagem interna e canal externo.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Communication\Domain\Port\CommunicationRepositoryInterface`
- `Pslms\Communication\Domain\Port\EmailSenderInterface`
- `Pslms\Communication\Domain\Port\WhatsAppSenderInterface`
- `Pslms\Communication\Domain\Port\AuditLoggerInterface`
- `Pslms\Communication\Domain\Port\ExternalMessageSenderInterface`
- `Pslms\Communication\Infrastructure\Http\WebhookExternalMessageSender`
- `Pslms\Communication\Domain\TemplateRenderer`
- `Pslms\Communication\Domain\CommunicationService`
- `Pslms\Communication\Domain\NotificationDispatcher`
- `Pslms\Communication\Infrastructure\Doctrine\DoctrineCommunicationRepository`
- `Pslms\Communication\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Communication\Infrastructure\Doctrine\OutboxConsumer`
- `Pslms\Communication\Infrastructure\Doctrine\DeadlineReminderScanner`
- `Pslms\Communication\Infrastructure\PrestaShop\PrestaShopMailSender`
- `Pslms\Communication\Infrastructure\Http\WebhookWhatsAppSender`
- `Pslms\Communication\Controller\Admin\CommunicationAdminController`
- `Pslms\Communication\Command\DispatchNotificationsCommand`

## Rotas

- `/pslms/communication`
- `/pslms/communication/templates`
- `/pslms/communication/send`
- `/pslms/communication/dispatch`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_audit_log`
- `pslms_communication`
- `pslms_communication_admin_index`
- `pslms_communication_inbox`
- `pslms_communication_preferences`
- `pslms_core`
- `pslms_course`
- `pslms_enrolment`
- `pslms_identity`
- `pslms_internal_message`
- `pslms_notification`
- `pslms_notification_preference`
- `pslms_notification_template`
- `pslms_outbox_event`

## Testes

- `CommunicationServiceTest.php`
