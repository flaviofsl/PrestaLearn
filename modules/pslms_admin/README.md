# pslms_admin

Operacao LMS dentro do admin Symfony do PrestaShop 9.2: dashboard por agregacao, busca global, relatorios CSV, tarefas manuais auditadas e saude do sistema.

Nao duplica formulario dos modulos de dominio. Dashboard mostra modulo ausente em vez de zero falso. Relatorio respeita loja e curso opcional, com teto de linhas. Tarefa manual chama servico existente de comunicacao e nota quando o modulo esta instalado, e expira matricula vencida pelo contrato de tabela.

Producao continua rodando por cron. Botao manual e para suporte e staging.
