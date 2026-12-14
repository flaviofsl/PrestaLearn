# Detalhe do `pslms_admin` e do `pslms_api`

Data: 2026-12-14  
Base: PrestaShop 9.2.2, Symfony 6.4, Hummingbird 2.1, tema filho `pslms`  
Estado atual: core, identity, course, enrolment, activities, grade, quiz, repository, communication e media implementados em código, validação local PHP/PHPUnit feita, instalação em loja real ainda pendente de staging.

## 1. Decisão central

`pslms_admin` não é um segundo painel paralelo nem um port do admin do Moodle. Ele é a camada de operação do LMS dentro do admin Symfony do PrestaShop: dashboard, busca global do LMS, relatórios, exportação, saúde do sistema, tarefas de manutenção e atalhos para as telas que cada módulo já tem.

`pslms_api` não é o Web Service do Moodle nem o webservice legado do PrestaShop. Ele é uma API REST própria, versionada, com token por integração, escopo por loja, rate limit, idempotência em escrita e contrato estável para integrar com CRM, app, automação e white label.

Os dois módulos leem e escrevem pelas tabelas e serviços dos módulos de domínio. Eles não duplicam regra de matrícula, nota, quiz ou comunicação. Quando precisam mudar estado, chamam o serviço do módulo dono ou gravam pelo mesmo contrato de tabela que os outros módulos já usam.

## 2. O que cada um resolve

| Problema hoje | Quem resolve |
|---|---|
| Admin espalhado em dez módulos sem visão geral | `pslms_admin` com dashboard e menu próprio |
| Suporte precisa achar aluno, curso, matrícula e pedido rápido | Busca global do LMS |
| Gestor quer saber venda, matrícula ativa, conclusão e nota média | Relatórios do `pslms_admin` |
| Operação precisa rodar expiração, dispatch, sync de nota e limpeza | Central de tarefas do `pslms_admin` |
| White label precisa integrar CRM ou automação | `pslms_api` com token e escopo |
| App mobile ou portal externo precisa listar curso e progresso | `pslms_api` leitura |
| Parceiro precisa matricular aluno sem entrar no admin | `pslms_api` escrita idempotente |
| Auditoria precisa saber quem fez o quê | Admin e API gravam no audit log do core |

## 3. `pslms_admin`

### 3.1 Menu e navegação

O módulo registra um menu LMS no admin do PrestaShop, com entrada única e subitens apontando para as rotas Symfony que os módulos já expõem. Nada de controller legado novo.

Subitens propostos:

- Dashboard
- Cursos
- Matrículas
- Alunos e papéis
- Atividades
- Notas
- Quizzes
- Arquivos e pacotes
- Comunicação
- Mídias
- Relatórios
- Tarefas e saúde
- Auditoria

Cada subitem respeita permissão do funcionário no PrestaShop. Quem não pode ver pedido não ganha acesso a relatório financeiro por atalho do LMS.

### 3.2 Dashboard

Cards calculados por leitura agregada, sem tabela nova de estatística na primeira versão:

- cursos publicados e arquivados;
- matrículas ativas, pendentes, suspensas, expiradas e canceladas;
- matrículas criadas nos últimos 7 e 30 dias;
- alunos com progresso iniciado e cursos concluídos;
- nota média por curso quando houver grade;
- notificações pendentes, falhadas e ignoradas;
- arquivos aguardando scan e pacotes SCORM/H5P;
- eventos de outbox não processados;
- última execução conhecida de expiração, dispatch e sync de nota, quando houver registro em auditoria.

Dashboard não inventa número. Se a tabela do módulo não existir porque ele não está instalado, o card mostra módulo ausente em vez de zero falso.

### 3.3 Busca global do LMS

Busca única por termo, com resultado agrupado:

- aluno por nome, e-mail e ID de cliente;
- curso por título, slug e ID;
- matrícula por ID, pedido e aluno;
- atividade por título e curso;
- arquivo por nome original;
- notificação por aluno e evento.

Cada resultado leva para a tela dona do dado. Busca não edita nada.

### 3.4 Relatórios

Relatórios da primeira versão, todos com filtro de loja, período e curso, exportação CSV:

1. Matrículas por curso e status.
2. Alunos por curso com progresso, última atividade e conclusão.
3. Notas por curso com média, maior, menor e total do aluno.
4. Quiz por tentativa, percentual, aprovação e pendência de essay.
5. Comunicação por evento, canal, status e falha.
6. Mídia por aluno, percentual assistido e conclusão.
7. Arquivos por curso, uso, tamanho e status de scan.
8. Auditoria por ator, ação, entidade e período.

Relatório pesado roda em lote com limite de linhas e aviso de truncamento. Exportação grande vira tarefa agendada em versão posterior, não trava a tela.

### 3.5 Tarefas e saúde

Central operacional com botão e registro em auditoria para:

- expirar matrícula vencida;
- consumir outbox, varrer prazo e despachar notificação;
- sincronizar nota de activity, workshop e quiz;
- reprocessar pedido pago para matrícula;
- verificar tabelas dos módulos instalados;
- verificar pasta de arquivos fora da web e permissão de escrita;
- verificar webhook WhatsApp configurado sem mostrar segredo;
- listar segredo de LTI e BigBlueButton ainda em JSON de atividade como pendência de segurança, sem exibir o valor.

Botão de tarefa não substitui cron. Ele existe para suporte e staging. Produção roda por cron chamando os comandos Symfony já existentes.

### 3.6 O que o admin não faz

- Não edita curso, atividade, nota ou matrícula por formulário duplicado. Ele leva para a tela do módulo dono.
- Não cria usuário paralelo. Aluno continua sendo cliente do PrestaShop.
- Não expõe segredo, token, chave de autoinscrição nem conteúdo de arquivo protegido.
- Não apaga dado LMS em massa. Arquivar, suspender e cancelar seguem regra do módulo dono.

## 4. `pslms_api`

### 4.1 Contrato

- Base: `/api/pslms/v1`
- Formato: JSON, UTF-8, datas ISO 8601 com timezone.
- Erro padronizado: `error.code`, `error.message`, `error.details` opcional.
- Paginação: `page`, `per_page` com teto, resposta com `data` e `meta`.
- Filtro explícito por recurso. Nada de query livre estilo Moodle.
- Versionamento na URL. Mudança incompatível vira `v2`, não quebra integração white label.

### 4.2 Autenticação e escopo

Token por integração, guardado com hash, nunca em texto puro. Cada token tem:

- loja permitida;
- nome da integração;
- escopos de leitura e escrita por recurso;
- data de criação, último uso e revogação;
- limite de requisição por minuto;
- IP permitido opcional para integração fixa.

Escopos propostos:

- `courses:read`
- `enrolments:read`, `enrolments:write`
- `students:read`
- `progress:read`
- `grades:read`
- `quizzes:read`
- `media:read`
- `notifications:write`
- `reports:read`

Token de leitura não matricula. Token de uma loja não lê outra. Token revogado falha fechado.

### 4.3 Idempotência e escrita segura

Escrita exige header `Idempotency-Key`. Repetir a mesma chave com mesmo corpo devolve a mesma resposta sem duplicar matrícula nem notificação. Mesma chave com corpo diferente devolve conflito.

Toda escrita grava auditoria com integração, escopo, recurso e resultado. Segredo nunca entra no log.

### 4.4 Endpoints da primeira versão

Leitura:

- `GET /courses` lista curso visível com slug, título, categoria, carga e produto ligado.
- `GET /courses/{id}` detalhe do curso e seções.
- `GET /courses/{id}/activities` atividades visíveis e tipo.
- `GET /students/{customer_id}` perfil de aprendizagem e papéis, sem dado sensível desnecessário.
- `GET /students/{customer_id}/enrolments` matrículas do aluno.
- `GET /students/{customer_id}/progress` progresso por curso e atividade.
- `GET /students/{customer_id}/grades` notas por curso.
- `GET /courses/{id}/enrolments` matrículas do curso.
- `GET /courses/{id}/media-progress` progresso de mídia por aluno.
- `GET /reports/summary` resumo igual ao dashboard, para BI externo.

Escrita:

- `POST /enrolments` matricula manual por cliente existente, curso, método manual e validade opcional.
- `POST /enrolments/{id}/suspend`
- `POST /enrolments/{id}/cancel`
- `POST /notifications` enfileira mensagem manual para aluno pelos canais permitidos.
- `POST /students/{customer_id}/roles` concede papel de professor ou gestor em curso, apenas com escopo administrativo separado.

Fora da primeira versão: criar curso completo por API, editar atividade, lançar nota manual, corrigir essay, upload de arquivo e pacote SCORM. Isso entra depois que staging validar o fluxo humano.

### 4.5 Webhook de saída

Além do outbox interno, a API pode entregar evento para URL do parceiro com assinatura HMAC:

- `student.enrolled`
- `enrolment.suspended`
- `enrolment.cancelled`
- `activity.completed`
- `quiz.graded`
- `grade.posted`
- `media.completed`
- `course.completed`, quando certificado e conclusão existirem

Entrega com retry, registro de tentativa e segredo por integração guardado fora de tabela comum ou cifrado. Sem assinatura válida, parceiro deve descartar.

## 5. Tabelas novas

`pslms_admin` não precisa de tabela própria na primeira versão. Ele lê agregação e grava auditoria no core.

`pslms_api` precisa de:

- `pslms_api_token`: loja, nome, hash do token, escopos, rate limit, IP permitido, último uso, revogação.
- `pslms_api_idempotency`: loja, token, chave, hash do corpo, status HTTP, resposta resumida, expiração.
- `pslms_api_request_log`: loja, token, método, rota, status, duração, criado em. Sem corpo sensível.
- `pslms_webhook_endpoint`: loja, URL, eventos, segredo cifrado ou referência de ambiente, ativo.
- `pslms_webhook_delivery`: evento, endpoint, status, tentativas, próximo retry, último erro resumido.

## 6. Segurança

- Admin usa sessão e permissão do funcionário do PrestaShop. Sem login paralelo.
- API usa token com hash, escopo mínimo, loja fixa, rate limit e revogação imediata.
- Nenhum endpoint devolve hash de chave de autoinscrição, segredo LTI/BigBlueButton, caminho físico de arquivo nem token.
- Dado pessoal mínimo: nome, e-mail e progresso só com escopo próprio.
- Escrita sempre auditada e idempotente.
- Erro não vaza SQL, caminho de servidor nem existência de aluno de outra loja.

## 7. Ordem de implementação

1. `pslms_admin` dashboard, menu, busca e saúde, somente leitura.
2. Relatórios CSV do admin.
3. Central de tarefas chamando comandos existentes.
4. `pslms_api` token, escopo, rate limit, log e leitura.
5. Escrita idempotente de matrícula, suspensão, cancelamento e notificação.
6. Webhook assinado com retry.
7. OpenAPI gerado a partir do contrato e coleção de exemplo para white label.

Admin antes da API porque ele ajuda staging e suporte já. API depois porque contrato público pede fluxo humano validado.

## 8. Critérios de aceite

### Admin

- Funcionário sem permissão não vê menu nem relatório financeiro.
- Dashboard mostra módulo ausente sem inventar zero.
- Busca encontra aluno, curso, matrícula, atividade, arquivo e notificação e leva para a tela dona.
- CSV respeita loja, período, curso e limite de linhas.
- Tarefa manual grava auditoria e não duplica matrícula, notificação nem nota.

### API

- Token inválido, revogado, de outra loja ou sem escopo falha fechado.
- Leitura pagina e filtra sem vazar dado de outra loja.
- Escrita sem `Idempotency-Key` é recusada.
- Repetir escrita idempotente não duplica matrícula nem notificação.
- Rate limit devolve erro claro sem derrubar a loja.
- Webhook só sai assinado, com retry registrado.

## 9. Decisões que ficam para o Flavio

- API pública entra no white label desde o lançamento ou só para integração interna?
- Parceiro pode matricular aluno por API ou só consultar?
- Webhook de saída é requisito comercial ou pode esperar certificado e conclusão?
- Relatório financeiro de curso entra no admin LMS ou continua só no PrestaShop?

Recomendação: implementar `pslms_admin` leitura e relatórios primeiro, deixar `pslms_api` leitura com token na sequência e só abrir escrita para parceiro depois de staging e certificado fecharem o ciclo do aluno.
