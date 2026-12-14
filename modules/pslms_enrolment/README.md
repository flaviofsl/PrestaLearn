# pslms_enrolment

Matricula LMS para PrestaShop 9.2 / Symfony 6.4.

Entrega: tabelas de matricula, coorte, membro, curso da coorte e chave de autoinscricao; servico idempotente de matricula; pedido pago gera matricula pelo hook actionValidateOrder, com reprocesso manual no admin para Pix e boleto aprovados depois; matricula manual, coorte, meta e autoinscricao com chave hasheada; suspensao, cancelamento e expiracao por comando pslms:enrolment:expire; Meus cursos na frente e admin Symfony de matriculas e coortes; auditoria e evento StudentEnrolled no outbox do core.

Depende de pslms_core e pslms_identity. Le curso e vinculo com produto pelo contrato de tabelas do pslms_course, que ainda sera implementado. Se essas tabelas ainda nao existem, o catalogo devolve vazio e o checkout nao quebra, mas nenhum curso e liberado ate o pslms_course existir.

Sem PHP neste ambiente, a validacao em staging continua obrigatoria.
