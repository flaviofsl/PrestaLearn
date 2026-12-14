# pslms_course

Curso LMS para PrestaShop 9.2 / Symfony 6.4. Fecha o contrato que o pslms_enrolment ja lia: tabelas pslms_course e pslms_course_product com id_pslms_course, id_shop, title, slug, visible e access_days.

Entrega: curso, secao, categoria, pre-requisito registrado, formatos topics, weeks, singleactivity e social reservado, vinculo com produto e combinacao exigindo produto virtual, widget no produto pelo hook displayProductAdditionalInfo, pagina do curso em meus-cursos/{slug} com acesso por matricula ativa ou papel teacher/manager, admin Symfony para criar curso, secao, categoria, vincular produto e arquivar, auditoria e testes de dominio.

Depende de pslms_core e pslms_identity. Com pslms_enrolment instalado, compra paga de produto vinculado passa a liberar o curso em Meus cursos.

Sem PHP neste ambiente, a validacao em staging continua obrigatoria.
