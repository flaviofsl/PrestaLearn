# pslms_communication

Comunicacao LMS para PrestaShop 9.2 / Symfony 6.4: fila de notificacao com dedupe e retry, template por evento e canal, preferencia do aluno, mensagem interna, e-mail pelo Mail do PrestaShop e ponte WhatsApp por webhook configurado por ambiente.

Eventos padrao: StudentEnrolled, GradePosted, QuizGraded, AssignDeadlineSoon, ForumReply e ManualMessage. O comando pslms:communication:dispatch consome o outbox do pslms_core, varre prazo de assign nas proximas 48 horas e despacha a fila. Aviso essencial ignora preferencia, aviso comum respeita descadastro por canal.

WhatsApp nao guarda segredo em tabela nesta versao: configure PSLMS_WHATSAPP_WEBHOOK_URL e PSLMS_WHATSAPP_WEBHOOK_TOKEN no ambiente apontando para o inbox da TeuSoftware. Campanha de marketing fica fora do LMS.
