# pslms_identity — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Perfil de aprendizagem, papel global/curso, identidade externa e voter de acesso ao curso.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Identity\Domain\Port\ProfileRepositoryInterface`
- `Pslms\Identity\Domain\Port\RoleRepositoryInterface`
- `Pslms\Identity\Domain\Port\ExternalIdentityRepositoryInterface`
- `Pslms\Identity\Domain\Port\AuditLoggerInterface`
- `Pslms\Identity\Domain\IdentityProfileService`
- `Pslms\Identity\Domain\ExternalAuthService`
- `Pslms\Identity\Domain\ExternalIdentityLinker`
- `Pslms\Identity\Domain\CourseRoleVoter`
- `Pslms\Identity\Application\GrantRoleHandler`
- `Pslms\Identity\Application\RevokeRoleHandler`
- `Pslms\Identity\Infrastructure\Doctrine\DoctrineProfileRepository`
- `Pslms\Identity\Infrastructure\Doctrine\DoctrineRoleRepository`
- `Pslms\Identity\Infrastructure\Doctrine\DoctrineExternalIdentityRepository`
- `Pslms\Identity\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Identity\Infrastructure\PrestaShop\CurrentStudentResolver`
- `Pslms\Identity\Controller\Admin\ProfileAdminController`
- `Pslms\Identity\Controller\Admin\RoleAdminController`

## Rotas

- `/pslms/identity/profiles`
- `/pslms/identity/roles`
- `/pslms/identity/roles`
- `/pslms/identity/roles/{id}/revoke`

## Tabelas e contratos citados no codigo

- `pslms_audit_log`
- `pslms_core`
- `pslms_identity`
- `pslms_identity_admin_roles`
- `pslms_identity_external`
- `pslms_identity_profile`
- `pslms_identity_role`

## Testes

- `CourseRoleVoterTest.php`
- `ExternalIdentityLinkerTest.php`
- `IdentityProfileServiceTest.php`
