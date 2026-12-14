# pslms_grade detalhado

Data: 2026-12-14. Base: P0 implementado e `pslms_activities` ondas 1 a 3, ainda pendentes de validação em staging com PrestaShop 9.2 real. Referência Moodle 5.3.2+: gradebook com categoria, item de nota, nota, escala, letra, outcome e relatórios em `grade/`, `gradereport`, `gradeexport` e `gradeimport`.

## Decisão

Não portar o gradebook inteiro do Moodle. Criar `pslms_grade` enxuto em Symfony, com categoria, item, nota e agregação calculada na leitura. Nota de atividade nasce na atividade, como já acontece em `assign` e `workshop`, e o gradebook sincroniza para um lugar único de leitura, relatório e exportação. Quiz, quando existir, entra pelo mesmo caminho.

Sem retrocompatibilidade: sem API de nota do Moodle, sem fórmula livre tipo planilha, sem outcome e sem escala customizada nesta primeira versão. Escala e outcome entram se houver demanda real de curso, não por paridade cega.

## Modelo

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_grade_category` | `id_shop`, `course_id`, `title`, `aggregation`, `weight`, `position` | Agregação `mean`, `weighted_mean` ou `sum`. |
| `ps_pslms_grade_item` | `id_shop`, `course_id`, `category_id`, `activity_id`, `source_type`, `title`, `max_grade`, `weight`, `visible` | `source_type`: `assign`, `workshop`, `quiz`, `manual`. Item de atividade é único por loja e atividade. |
| `ps_pslms_grade_grade` | `id_shop`, `item_id`, `course_id`, `customer_id`, `grade`, `feedback`, `source`, `overridden` | Único por loja, item e aluno. Nota manual com `overridden = 1` não é sobrescrita pela sincronização. |
| `ps_pslms_grade_letter` | `id_shop`, `course_id`, `letter`, `min_percent` | Letra por faixa percentual do curso. Sem letra cadastrada, relatório mostra só percentual. |

## Agregação

Tudo normaliza para percentual do item: nota dividida por `max_grade`.

- `mean`: média simples dos percentuais dos itens com nota.
- `weighted_mean`: média ponderada pelo `weight` do item.
- `sum`: soma das notas dividida pela soma dos `max_grade` dos itens com nota.
- Total do curso: média ponderada das categorias com nota, pelo `weight` da categoria. Categoria sem peso usa peso 1.
- Item sem nota não entra no cálculo e não vira zero escondido. Se a regra comercial for zero para não entregue, isso é decisão explícita futura, não padrão silencioso.
- Item invisível não aparece para aluno e não entra no total do aluno. Professor e gestor veem.

## Sincronização com activities

- `assign`: cria item se não existir, usando título e `max_grade` do conteúdo da atividade, e copia nota e feedback de entrega avaliada.
- `workshop`: cria item se não existir e grava a média das avaliações por pares recebidas pelo autor da entrega.
- Sincronização é idempotente e pode rodar de novo sem duplicar item nem nota.
- Nota manual sobrescrita pelo professor no gradebook vence a sincronização.
- Comando Symfony `pslms:grade:sync` roda para uma loja ou todas as lojas com atividade avaliável. Admin também tem botão de sincronizar.

## Telas e rotas

Admin Symfony:

```text
GET  /admin/pslms/grades
POST /admin/pslms/grade-categories
POST /admin/pslms/grade-items
POST /admin/pslms/grade-items/{id}/grades
POST /admin/pslms/grades/sync
GET  /admin/pslms/grades/export?course_id={id}
```

Front, adaptador fino:

```text
GET /meus-cursos/{slug}/notas
```

Aluno vê itens visíveis, nota, máximo, percentual, feedback, total por categoria e total do curso com letra quando houver faixa cadastrada. Sem matrícula ativa ou papel de professor/gestor, não acessa.

Exportação CSV do admin traz uma linha por aluno e item, com curso, item, aluno, nota, máximo, percentual e feedback. Importação de CSV fica fora desta versão, porque importação sem regra de conflito vira fonte de nota errada.

## Critério de aceite

- Admin cria categoria e item manual, lança nota e aluno vê no relatório.
- Sincronização cria item de assign e workshop e traz nota sem duplicar ao rodar de novo.
- Nota manual sobrescrita não volta ao valor da atividade na sincronização seguinte.
- Agregação média, média ponderada e soma batem com cálculo manual em teste unitário.
- Item invisível não aparece nem pesa no total do aluno.
- CSV exporta nota, máximo, percentual e feedback do curso escolhido.
- Cliente sem matrícula não abre relatório de notas por URL direta.

## Fora desta versão

Outcome, escala customizada, fórmula livre, importação CSV, nota de grupo, rubrica e guia de marcação. Rubrica volta junto de assign avançado se houver demanda, não como tabela morta agora.
