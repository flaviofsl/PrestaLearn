# pslms_identity

Identidade unica do LMS para PrestaShop 9.2 / Symfony 6.4. Quem compra e quem estuda: nao ha usuario Moodle separado nem senha nova.

Entrega: instalador das tabelas de perfil, identidade externa e papel; perfil de aprendizagem criado sem travar checkout; papeis student, teacher e manager globais ou por curso, com course_id 0 para papel global; voter de acesso combinando papel, matricula e prazo; vinculo de identidade externa preparado para oauth2, ldap, shibboleth e lti, sem ativar provedor no P0; telas admin Symfony de perfis e papeis; pagina front fina em meus-cursos/perfil; auditoria de concessao e revogacao na tabela do pslms_core.

Depende de pslms_core instalado e ativo. Sem PHP neste ambiente, a validacao em staging continua obrigatoria.
