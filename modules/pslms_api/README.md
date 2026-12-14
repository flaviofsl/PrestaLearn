# pslms_api

API REST de leitura do LMS para PrestaShop 9.2 / Symfony 6.4 em /api/pslms/v1, com token por integracao guardado com hash, escopo por recurso, loja fixa no token, rate limit por minuto, IP permitido opcional, log de requisicao sem corpo sensivel e erro JSON padronizado.

Endpoints de leitura: cursos, detalhe do curso, atividades, matriculas por curso e aluno, aluno, progresso, notas, progresso de midia e resumo. Escrita idempotente e webhook ficam para a proxima etapa, a tabela de idempotencia ja nasce preparada.

Token em texto puro so aparece uma vez na criacao no admin. Revogar falha fechado.
