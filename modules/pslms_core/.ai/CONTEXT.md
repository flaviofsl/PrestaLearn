# pslms_core — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Configuracao compartilhada, campo customizado, disponibilidade, filtro de texto, auditoria, outbox, widget e busca do aluno.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Core\Domain\Clock\ClockInterface`
- `Pslms\Core\Domain\Port\AuditLoggerInterface`
- `Pslms\Core\Domain\Port\DomainEventRecorderInterface`
- `Pslms\Core\Domain\Availability\AvailabilityEvaluator`
- `Pslms\Core\Domain\CustomField\CustomFieldValidator`
- `Pslms\Core\Domain\Text\TextFilterPipeline`
- `Pslms\Core\Domain\Permission\BasePermissionVoter`
- `Pslms\Core\Infrastructure\Clock\SystemClock`
- `Pslms\Core\Infrastructure\PrestaShop\ShopContextResolver`
- `Pslms\Core\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Core\Infrastructure\Doctrine\DoctrineDomainEventRecorder`
- `Pslms\Core\Controller\Admin\HealthController`
- `Pslms\Core\Domain\StudentSearchService`
- `Pslms\Core\Domain\WidgetService`
- `Pslms\Core\Domain\CustomField\CustomFieldValidator`
- `Pslms\Core\Domain\CustomField\CustomFieldService`

## Rotas

- `/pslms/core/health`

## Tabelas e contratos citados no codigo

- `pslms_activity`
- `pslms_activity_completion`
- `pslms_audit_log`
- `pslms_availability_rule`
- `pslms_badge`
- `pslms_badge_award`
- `pslms_calendar_event`
- `pslms_certificate`
- `pslms_core`
- `pslms_course`
- `pslms_custom_field`
- `pslms_custom_field_value`
- `pslms_enrolment`
- `pslms_glossary_entry`
- `pslms_internal_message`
- `pslms_media_item`
- `pslms_outbox_event`
- `pslms_setting`

## Testes

- `AvailabilityEvaluatorTest.php`
- `BasePermissionVoterTest.php`
- `CustomFieldValidatorTest.php`
- `TextFilterPipelineTest.php`
