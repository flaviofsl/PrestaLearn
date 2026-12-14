# pslms_engagement — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Calendario, grupo, badge, competencia e plano de aprendizagem.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Engagement\Domain\EngagementService`
- `Pslms\Engagement\Infrastructure\Doctrine\DoctrineEngagementRepository`
- `Pslms\Engagement\Controller\Admin\EngagementAdminController`

## Rotas

- `/pslms/engagement`
- `/pslms/engagement/events`
- `/pslms/engagement/groups`
- `/pslms/engagement/groups/{id}/members`
- `/pslms/engagement/badges`
- `/pslms/engagement/badges/{id}/award`
- `/pslms/engagement/competencies`
- `/pslms/engagement/competencies/{id}/rate`

## Tabelas e contratos citados no codigo

- `pslms_badge`
- `pslms_badge_award`
- `pslms_calendar_event`
- `pslms_competency`
- `pslms_competency_rating`
- `pslms_core`
- `pslms_course_group`
- `pslms_course_group_member`
- `pslms_engagement`
- `pslms_engagement_admin_index`
- `pslms_enrolment`

## Testes

- **Sem teste. Lacuna conhecida.**
