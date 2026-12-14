# Auditoria dos módulos pslms contra as regras do .ai do PrestaShop

Data: 2026-12-14. Base: `.ai/CONTEXT.md`, `.ai/GOTCHAS.md`, `.ai/MULTISTORE.md` e `.ai/CONTAINERS.md` do PrestaShop 9.2 no repositório, contra os 15 módulos `pslms_*`.

## Conforme

- `declare(strict_types=1)` em todos os arquivos PHP dos módulos.
- Classes de `src/` são `final` por padrão: 240 declarações `final class` encontradas.
- Sem `ObjectModel` em código LMS, salvo menção em comentário/documentação do core.
- Serviço definido em YAML, `config/services.yml` e `config/routes.yml` nos 15 módulos.
- Domínio em PHP puro com repositório Doctrine DBAL, sem regra pesada em controller admin.
- Multiloja por `id_shop` nas tabelas LMS e token de API fixo por loja.
- Handler de aplicação existe em curso e matrícula, aproximando CQRS sem usar o CommandBus do core.

## Divergente

1. **Instalador usa `Db::getInstance()`** em 13 módulos. A regra do `.ai` diz não usar em código novo e preferir Doctrine. Instalador de módulo é fronteira legada do PrestaShop, mas ainda é divergência a registrar e, se possível, trocar por conexão Doctrine no install.
2. **CQRS formal do core não é usado.** Não há Command/Query despachado por `CommandBus`/`QueryBus` nem handler em `src/Adapter`. Serviço de domínio e handler próprio cumprem separação, mas não o padrão do core.
3. **Controller front legado** continua como adaptador de rota, com `new` e acesso a contexto da loja. É limite do PrestaShop para módulo front, mas diverge do controller Symfony fino do admin.
4. **Catch genérico** `Throwable` aparece 16 vezes, principalmente em serviço que tolera tabela ausente. A regra pede exceção de domínio específica.
5. **Tradução** quase não usa `TranslatorInterface::trans()` direto. Texto de tela está majoritariamente em inglês fixo no Twig/Smarty, fora do catálogo de tradução.
6. **Teste desigual.** `pslms_engagement` não tem teste e os últimos commits de parciais não trouxeram teste novo. A regra do `.ai` pede teste acompanhando comportamento novo.
7. **Sem contexto `.ai` próprio** dos módulos LMS. Quem for mexer depois não tem `CONTEXT.md` por módulo nem skill de tarefa recorrente.
8. **Grid/Form do core não são usados** nas telas admin LMS. Formulário é HTML/Twig simples, sem Grid definition, Form type, data provider/handler do padrão PrestaShop.
9. **Admin API** própria em `/api/pslms/v1`, fora do padrão `ps_apiresources`, escopo e OpenAPI do core. Decisão de produto registrada, mas divergente do padrão.
10. **Segredo em JSON de atividade** para LTI/BigBlueButton continua pendente, contra a prática de configuração segura.

## Prioridade de correção

1. Teste do `pslms_engagement` e dos serviços novos sem cobertura.
2. Contexto `.ai` por módulo LMS, no padrão do core.
3. Trocar catch genérico por exceção específica onde mascara erro.
4. Tradução das telas principais com domínio próprio.
5. Avaliar Grid/Form do core nas telas admin mais usadas, começando por curso, matrícula e nota.
6. Decidir se CQRS formal vale o custo para módulo, ou registrar handler próprio como padrão do PrestaLearn.

## Conclusão

Os módulos estão alinhados com o espírito do `.ai`, Symfony, domínio puro, sem legado novo e multiloja, mas não com a letra completa do core em CQRS, Grid/Form, tradução, Admin API e teste por comportamento. Nada disso bloqueia staging, mas bloqueia dizer que segue o padrão oficial do PrestaShop sem ressalva.
