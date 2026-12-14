# pslms_api

API REST de leitura e escrita idempotente do LMS para PrestaShop 9.2 / Symfony 6.4 em /api/pslms/v1, com token por integracao guardado com hash, escopo por recurso, loja fixa no token, rate limit por minuto, IP permitido opcional, log de requisicao sem corpo sensivel e erro JSON padronizado.

Endpoints de leitura: cursos, detalhe do curso, atividades, matriculas por curso e aluno, aluno, progresso, notas, progresso de midia e resumo. Escrita com Idempotency-Key obrigatoria: matricula manual, suspensao, cancelamento, notificacao e papel, cada um com escopo proprio. Repetir mesma chave e corpo devolve a resposta gravada por 7 dias, mesma chave com corpo diferente devolve conflito. Webhook de saida assinado com HMAC SHA-256, segredo cifrado com AES-256-GCM usando PSLMS_WEBHOOK_ENCRYPTION_KEY de ambiente, retry com backoff e entrega a partir do outbox sem marcar o outbox como processado. Eventos ligados hoje: student.enrolled, course.completed e certificate.issued, mais webhook.test manual.

Token em texto puro so aparece uma vez na criacao no admin. Revogar falha fechado.
