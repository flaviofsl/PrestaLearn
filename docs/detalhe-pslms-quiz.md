# pslms_quiz detalhado

Data: 2026-12-14. Base: P0, `pslms_activities` ondas 1 a 3 e `pslms_grade` implementados, pendentes de validação em staging com PrestaShop 9.2 real. Referência Moodle 5.3.2+: `mod/quiz`, `mod/qbank`, 18 tipos `qtype` e 11 comportamentos `qbehaviour`.

## Decisão

Não portar o motor de questões do Moodle. Criar `pslms_quiz` com banco de questões reutilizável, quiz por curso, tentativa com correção automática e nota sincronizável para o `pslms_grade`. Questão é dado de autor, resposta é dado de aluno, tentativa guarda nota e estado. Nada de `question_attempt` genérico com step e behaviour nesta versão.

Sem retrocompatibilidade: sem API `qtype`/`qbehaviour`, sem importação GIFT/XML do Moodle nesta versão, sem questão calculada com fórmula e sem arrastar e soltar. Importação entra depois com validador próprio, se houver banco de questões real para migrar.

## Tipos de questão desta versão

| Tipo | Correção | Regra |
|---|---|---|
| `multichoice` | Automática | Uma ou várias respostas. Várias respostas dá crédito parcial proporcional e desconta escolha errada, sem ficar negativo. |
| `truefalse` | Automática | Verdadeiro ou falso. |
| `shortanswer` | Automática | Comparação sem diferenciar maiúscula e espaço nas pontas, aceita lista de respostas. |
| `numerical` | Automática | Valor com tolerância absoluta configurável. |
| `matching` | Automática | Pares termo e definição, crédito proporcional aos pares certos. |
| `essay` | Manual | Professor lança nota e feedback da resposta, tentativa recalcula. |

Fora desta versão: `calculated`, `ddwtos`, `ddmarker`, `gapselect`, `multianswer`, `random`, `description` como questão e tipos de terceiros. `random` volta como sorteio de categoria do banco quando houver banco grande de verdade.

## Modelo

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_qbank_category` | `id_shop`, `course_id`, `title` | Banco por curso. Banco global da loja fica para depois. |
| `ps_pslms_qbank_question` | `id_shop`, `course_id`, `category_id`, `type`, `title`, `question_text`, `options_json`, `correct_json`, `default_mark`, `feedback` | Gabarito nunca vai para a tela do aluno antes da entrega. |
| `ps_pslms_quiz` | `id_shop`, `course_id`, `section_id`, `title`, `intro`, `time_limit_minutes`, `max_attempts`, `pass_percent`, `grade_method`, `shuffle_questions`, `visible` | `grade_method`: `highest`, `latest` ou `average`. Zero em limite de tempo ou tentativas significa sem limite. |
| `ps_pslms_quiz_question` | `id_shop`, `quiz_id`, `question_id`, `position`, `mark` | Nota da questão no quiz pode diferir do padrão do banco. |
| `ps_pslms_quiz_attempt` | `id_shop`, `quiz_id`, `course_id`, `customer_id`, `attempt_number`, `status`, `started_at`, `submitted_at`, `grade`, `max_grade`, `percent`, `question_order_json` | Status `in_progress`, `submitted` aguardando essay, ou `graded`. Ordem sorteada fica gravada na tentativa. |
| `ps_pslms_quiz_answer` | `id_shop`, `attempt_id`, `question_id`, `answer_json`, `mark_awarded`, `graded`, `feedback` | Único por tentativa e questão. |

## Regras de tentativa

- Só aluno com matrícula ativa ou papel `teacher`/`manager` abre quiz. Quiz invisível não abre para aluno.
- Tentativa nova respeita `max_attempts`. Tentativa em andamento é retomada, não duplicada.
- Tempo limite é conferido na entrega pelo servidor, usando `started_at`. Entrega depois do limite é aceita com marca de atraso no feedback da tentativa, não descartada em silêncio. Descartar resposta de aluno por relógio é decisão comercial, não padrão.
- Correção automática acontece na entrega. Com essay sem nota, tentativa fica `submitted`. Depois da correção manual, vira `graded` e recalcula percentual.
- Nota final para o gradebook segue `grade_method` entre tentativas avaliadas: maior, última ou média.
- Sincronização do `pslms_grade` passa a ler quiz também, criando item com `source_type = quiz`. Item de quiz e item de atividade com mesmo número não colidem, porque a busca do item passa a considerar o tipo de origem.
- Gabarito e feedback de questão aparecem só depois da entrega, na tela de resultado da tentativa.

## Telas e rotas

Admin Symfony:

```text
GET  /admin/pslms/quizzes
POST /admin/pslms/qbank-categories
POST /admin/pslms/qbank-questions
POST /admin/pslms/quizzes
POST /admin/pslms/quizzes/{id}/questions
POST /admin/pslms/quiz-attempts/{id}/essay-grade
```

Front, adaptador fino:

```text
GET  /meus-cursos/{slug}/quizzes
GET  /meus-cursos/{slug}/quiz/{id}
POST /meus-cursos/{slug}/quiz/{id}/entregar
```

Aluno vê lista de quizzes do curso, inicia ou retoma tentativa, responde e recebe resultado com nota, percentual, aprovação pela nota de corte e feedback por questão já corrigida.

## Critério de aceite

- Admin cria categoria, questão dos seis tipos, quiz e monta o quiz com questões do banco.
- Aluno matriculado faz tentativa, entrega e recebe correção automática de multichoice, truefalse, shortanswer, numerical e matching.
- Multichoice de várias respostas dá crédito parcial sem nota negativa.
- Essay deixa tentativa aguardando correção, professor lança nota e percentual recalcula.
- Limite de tentativas bloqueia tentativa nova e tentativa em andamento é retomada.
- Nota final por maior, última ou média entra no gradebook pela sincronização sem duplicar.
- Cliente sem matrícula não abre quiz nem lista por URL direta e gabarito não aparece antes da entrega.

## Fora desta versão

Importação GIFT/XML, questão calculada, arrastar e soltar, sorteio aleatório de categoria, penalidade por tentativa, feedback adaptativo por tentativa, Safe Exam Browser e relatório estatístico de questão. Estatística de questão volta com dado real de tentativa, não antes.
