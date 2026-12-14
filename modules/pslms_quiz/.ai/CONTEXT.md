# pslms_quiz — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Banco de questoes, quiz, tentativa, correcao automatica/manual e comportamento de questao.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Quiz\Domain\Port\QuizRepositoryInterface`
- `Pslms\Quiz\Domain\Port\AccessCheckerInterface`
- `Pslms\Quiz\Domain\Port\AuditLoggerInterface`
- `Pslms\Quiz\Domain\QuestionGrader`
- `Pslms\Quiz\Domain\QuestionFormatService`
- `Pslms\Quiz\Domain\BehaviourCalculator`
- `Pslms\Quiz\Domain\QuestionBankService`
- `Pslms\Quiz\Domain\QuizService`
- `Pslms\Quiz\Infrastructure\Doctrine\DoctrineQuizRepository`
- `Pslms\Quiz\Infrastructure\Doctrine\DoctrineAccessChecker`
- `Pslms\Quiz\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Quiz\Controller\Admin\QuizAdminController`

## Rotas

- `/pslms/quizzes`
- `/pslms/qbank-categories`
- `/pslms/qbank-questions`
- `/pslms/quizzes`
- `/pslms/quizzes/{id}/questions`
- `/pslms/quiz-attempts/{id}/essay-grade`

## Tabelas e contratos citados no codigo

- `pslms_audit_log`
- `pslms_core`
- `pslms_course`
- `pslms_enrolment`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_qbank_category`
- `pslms_qbank_comment`
- `pslms_qbank_history`
- `pslms_qbank_question`
- `pslms_qbank_tag`
- `pslms_quiz`
- `pslms_quiz_admin_index`
- `pslms_quiz_answer`
- `pslms_quiz_attempt`
- `pslms_quiz_list`
- `pslms_quiz_question`
- `pslms_quiz_submit`
- `pslms_quiz_view`

## Testes

- `BehaviourCalculatorTest.php`
- `QuestionFormatServiceTest.php`
- `QuestionGraderTest.php`
- `QuestionTypesTest.php`
