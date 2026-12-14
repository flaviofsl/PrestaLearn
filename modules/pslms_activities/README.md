# pslms_activities

Atividades LMS ondas 1, 2 e 3 do P1 para PrestaShop 9.2 / Symfony 6.4: label, page, resource, url, folder, book, lesson, subsection, choice, feedback, glossary, forum, assign, workshop, wiki e data.

Motor unico com handler de validacao por tipo, tabela de atividade e conclusao por aluno, lista agrupada por secao, pagina da atividade, conclusao por visualizacao ou manual idempotente, progresso percentual na leitura, admin Symfony e acesso por matricula ativa ou papel teacher/manager.

Upload de arquivo, quiz, SCORM, H5P e LTI ficam para as ondas seguintes do detalhe do P1. Assign tem entrega por texto ou URL de arquivo, prazo, reenvio e nota com feedback no admin. Workshop tem fases, entrega e avaliacao por pares sem autoavaliacao. Wiki tem pagina versionada com revisao. Data tem campos configuraveis, validacao por tipo e aprovacao opcional. Nota de assign e workshop fica na tabela da atividade ate o pslms_grade existir. Choice tem voto unico ou alteravel, feedback valida pergunta obrigatoria, escala e opcao, glossary aceita verbete de aluno com aprovacao opcional e forum tem topico, resposta e ocultacao por repositorio para moderacao. Sem PHP neste ambiente, a validacao em staging continua obrigatoria.
