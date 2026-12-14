# pslms_moodle_compat — AI Context

Compatibilidade com instalacao antiga do Moodle 5.3: 501 tabelas `mdl_*` portadas como estao em `sql/moodle-5.3-schema.sql`, criadas com `CREATE TABLE IF NOT EXISTS`, sem apagar dado existente. Modulos LMS continuam com tabelas `pslms_*`; a ponte le `mdl_course`, `mdl_user`, `mdl_enrol` e afins. Decisao de 2026-12-14 substitui a regra anterior de sem retrocompatibilidade apenas para schema/dado antigo.
