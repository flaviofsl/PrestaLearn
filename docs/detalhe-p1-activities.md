# P1 detalhado — activities primeiro

Data: 2026-12-14. Base: P0 implementado em `workspace/moodle-prestashop/implementation` com tema filho do Hummingbird, `pslms_core`, `pslms_identity`, `pslms_course` e `pslms_enrolment`, ainda pendente de validação em staging com PrestaShop 9.2 real. Moodle de referência: 5.3.2+, com 23 atividades nativas em `public/mod`.

## Decisão

Não criar 23 módulos. Criar um módulo `pslms_activities` com motor de atividade e handler por tipo. Atividade é item dentro de seção de curso, com posição, visibilidade, conteúdo validado por tipo e conclusão por aluno.

Sem retrocompatibilidade: sem API `mod` do Moodle, sem `lib.php` de atividade, sem backup/restore Moodle, sem nota dentro de activities. Nota é do futuro `pslms_grade`. Quiz é do futuro `pslms_quiz`, mesmo que no Moodle `quiz` e `qbank` sejam `mod`.

## Ondas de implementação

### Onda 1, implementada nesta entrega

Tipos de conteúdo e navegação, que destravam curso real sem avaliação:

| Tipo Moodle | Destino | Conteúdo validado | Conclusão |
|---|---|---|---|
| `label` | Texto curto na seção | `text` | Ao visualizar a lista |
| `page` | Página de conteúdo | `content_html` filtrado | Ao abrir |
| `resource` | Arquivo ou link de arquivo | `file_url`, `file_name` | Ao abrir |
| `url` | Link externo | `url` http/https | Ao abrir |
| `folder` | Lista de arquivos/links | `items[]` com título e URL | Manual ou ao abrir |
| `book` | Capítulos sequenciais | `chapters[]` com título e HTML | Manual, depois de abrir |
| `lesson` | Páginas sequenciais simples | `pages[]` com título e HTML | Manual, depois de abrir |
| `subsection` | Agrupador visual | `description` | Sem conclusão própria |

Upload de arquivo ainda não entra nesta onda. `resource` e `folder` trabalham com URL de arquivo já hospedado. Upload com antivírus, limite por loja e armazenamento S3/local é tarefa própria do `pslms_repository`, para não improvisar upload dentro de activities.

### Onda 2, interação simples

`choice` como enquete com uma resposta por aluno, `feedback` como formulário simples sem nota, `glossary` como verbetes pesquisáveis e `forum` como tópicos e respostas com moderação. Cada um ganha tabela própria de resposta, sem inflar `content_json` com dado de aluno.

### Onda 3, avaliação e colaboração

`assign` com entrega e devolutiva, `workshop` com avaliação por pares, `wiki` com histórico de edição e `data` como banco de registros configurável. Depende de `pslms_grade` para nota e de regra de arquivo do `pslms_repository`.

### Onda 4, padrão externo e integração

`scorm` e `imscp` com player e rastreamento, `h5pactivity` com biblioteca H5P, `lti` como ferramenta externa, `bigbluebuttonbn` como aula ao vivo e `quiz`/`qbank` no módulo `pslms_quiz`. Nenhum desses deve bloquear conteúdo simples da onda 1.

## Modelo de dados da onda 1

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_activity` | `id_shop`, `course_id`, `section_id`, `type`, `title`, `summary`, `content_json`, `position`, `visible`, `completion_mode`, `created_at`, `updated_at` | Tipo validado por handler registrado. Conteúdo de aluno nunca vai em `content_json`. |
| `ps_pslms_activity_completion` | `id_shop`, `activity_id`, `course_id`, `customer_id`, `status`, `completed_at`, `created_at`, `updated_at` | Único por loja, atividade e cliente. Status `in_progress` ou `completed`. Reabrir não apaga conclusão. |

`completion_mode`: `none`, `view` ou `manual`. Tipo define o padrão, admin pode ajustar dentro do permitido pelo handler.

## Regras

- Só aluno com matrícula ativa ou papel `teacher`/`manager` abre atividade. A checagem lê os contratos de tabela de enrolment e identity, como o `pslms_course` já faz.
- Atividade invisível não aparece para aluno e não pode ser aberta por URL direta. Professor e gestor veem para revisar.
- Handler valida o conteúdo na criação e na edição. `url` sem http/https é recusada, `book` sem capítulo é recusado, `folder` sem item é recusado.
- Conclusão é idempotente. Abrir de novo, clicar de novo ou reprocessar não duplica registro nem muda a primeira data de conclusão.
- Progresso do curso nesta onda é percentual de atividades visíveis concluídas, calculado na leitura. Sem tabela de progresso ainda, para não criar fonte dupla antes de quiz e nota.
- Excluir atividade com conclusão registrada é proibido na prática do admin: arquivar com `visible = 0`. Exclusão física fica fora da tela.

## Rotas

Admin Symfony:

```text
GET  /admin/pslms/activities
POST /admin/pslms/activities
POST /admin/pslms/activities/{id}/archive
```

Front, adaptador fino:

```text
GET  /meus-cursos/{slug}/atividades
GET  /meus-cursos/{slug}/atividade/{id}
POST /meus-cursos/{slug}/atividade/{id}/concluir
```

A página do curso do P0 ganha link para a lista de atividades. A lista agrupa por seção na ordem da seção e da posição da atividade.

## Critério de aceite da onda 1

- Admin cria atividade dos oito tipos da onda 1 em curso e seção existentes.
- Conteúdo inválido por tipo é recusado com mensagem clara.
- Aluno matriculado vê a lista agrupada por seção, abre página, recurso, URL, pasta, livro e lição, e marca conclusão onde o modo é manual.
- Atividade de conclusão por visualização conclui ao abrir, uma vez só.
- Cliente sem matrícula e aluno suspenso ou expirado não abrem atividade por URL direta.
- Percentual de progresso da lista bate com atividades visíveis concluídas.
- Professor do curso revisa atividade invisível sem matrícula de aluno.

## Fora desta entrega

Upload de arquivo, nota, tentativa de quiz, entrega de tarefa, fórum, SCORM, H5P, LTI, BigBlueButton, certificado e migração de atividade antiga do Moodle. Cada um entra na onda indicada, com tabela própria quando houver dado de aluno.
