# pslms_grade

Livro de notas LMS para PrestaShop 9.2 / Symfony 6.4: categoria, item, nota, letra por faixa, agregacao media, media ponderada e soma, relatorio do aluno, exportacao CSV e sincronizacao idempotente de assign e workshop.

Nota manual lancada no gradebook e marcada como sobrescrita e nao volta ao valor da atividade na sincronizacao seguinte. Item invisivel nao aparece nem pesa no total do aluno. Outcome, escala customizada, formula livre e importacao CSV ficam fora desta versao.

Comando: `php bin/console pslms:grade:sync <shop_id>`. Sem PHP neste ambiente, validacao em staging continua obrigatoria.
