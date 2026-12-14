# pslms_media — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Video/audio, legenda WebVTT, progresso, retomada e conclusao por percentual.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Media\Domain\Port\MediaRepositoryInterface`
- `Pslms\Media\Domain\Port\AccessCheckerInterface`
- `Pslms\Media\Domain\Port\AuditLoggerInterface`
- `Pslms\Media\Domain\EmbedUrlBuilder`
- `Pslms\Media\Domain\MediaProgressService`
- `Pslms\Media\Infrastructure\Doctrine\DoctrineMediaRepository`
- `Pslms\Media\Infrastructure\Doctrine\DoctrineAccessChecker`
- `Pslms\Media\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Media\Controller\Admin\MediaAdminController`

## Rotas

- `/pslms/media`
- `/pslms/media`
- `/pslms/media/{id}/captions`

## Tabelas e contratos citados no codigo

- `pslms_activity_completion`
- `pslms_audit_log`
- `pslms_core`
- `pslms_course`
- `pslms_enrolment`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_media`
- `pslms_media_admin_index`
- `pslms_media_caption`
- `pslms_media_item`
- `pslms_media_list`
- `pslms_media_player`
- `pslms_media_progress`
- `pslms_repository`

## Testes

- `MediaProgressServiceTest.php`
