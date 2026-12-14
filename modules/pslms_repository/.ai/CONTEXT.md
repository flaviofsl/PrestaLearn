# pslms_repository — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Arquivo protegido, pacote SCORM/H5P, nuvem por webhook, conversao, plagio e portfolio.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Repository\Domain\Port\FileRepositoryInterface`
- `Pslms\Repository\Domain\Port\AccessCheckerInterface`
- `Pslms\Repository\Domain\Port\AuditLoggerInterface`
- `Pslms\Repository\Domain\UploadValidator`
- `Pslms\Repository\Domain\ClamAvScanner`
- `Pslms\Repository\Domain\CloudRepositoryService`
- `Pslms\Repository\Domain\ExternalServices`
- `Pslms\Repository\Domain\PackageExtractor`
- `Pslms\Repository\Domain\ScormManifestParser`
- `Pslms\Repository\Domain\DownloadAuthorizer`
- `Pslms\Repository\Domain\RepositoryService`
- `Pslms\Repository\Infrastructure\Doctrine\DoctrineFileRepository`
- `Pslms\Repository\Infrastructure\Doctrine\DoctrineAccessChecker`
- `Pslms\Repository\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Repository\Controller\Admin\RepositoryAdminController`
- `Pslms\Repository\Domain\ContentBankService`

## Rotas

- `/pslms/repository`
- `/pslms/repository/upload`
- `/pslms/repository/package`

## Tabelas e contratos citados no codigo

- `pslms_audit_log`
- `pslms_content_bank_item`
- `pslms_core`
- `pslms_course`
- `pslms_enrolment`
- `pslms_file`
- `pslms_file_usage`
- `pslms_files`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_package`
- `pslms_repository`
- `pslms_repository_admin_index`
- `pslms_repository_download`
- `pslms_repository_package`

## Testes

- `RepositoryDomainTest.php`
