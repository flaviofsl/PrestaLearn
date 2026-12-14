# pslms_ai — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Assistente de curso e rascunho de questao/texto com provedor configurado por ambiente.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Ai\Domain\Port\AiProviderInterface`
- `Pslms\Ai\Domain\AiAssistantService`
- `Pslms\Ai\Infrastructure\Http\OpenAiCompatibleProvider`
- `Pslms\Ai\Controller\Admin\AiAdminController`

## Rotas

- `/pslms/ai`
- `/pslms/ai/course-assist`
- `/pslms/ai/editor`

## Tabelas e contratos citados no codigo

- `pslms_ai`
- `pslms_core`

## Testes

- `AiAssistantServiceTest.php`
