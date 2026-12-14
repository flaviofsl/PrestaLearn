# Roteiro de validação em staging — PrestaLearn

Base: commit `6f92d33` de `flaviofsl/PrestaLearn`, 15 módulos + tema filho do Hummingbird.
Validação local já feita em 2026-12-14: `php -l` limpo em 353 arquivos PHP, 15 módulos com
`config/services.yml` + `config/routes.yml`, PHPUnit 45 testes / 156 asserções.

Este roteiro prova o que a validação local **não** prova: instalação, container Symfony,
hooks, rotas de front, checkout, e-mail e cron numa loja PrestaShop 9.2 real.
Nada aqui é opcional para chamar o produto de vendável — é o portão.

Como usar: execute as fases em ordem. Cada fase tem um critério de saída; se uma fase
falhar, pare, registre o erro exato (tela, URL, mensagem, log) e corrija antes de seguir,
porque as fases seguintes dependem dela. Anote para cada item: passou / falhou / não testado,
com evidência (print, resposta HTTP ou linha de log).

---

## Fase 0 — Ambiente

- [ ] Loja PrestaShop **9.2.x** limpa (sem módulos de terceiros além do necessário), PHP 8.1+,
      MySQL/MariaDB, HTTPS válido (a API e os webhooks exigem).
- [ ] Hummingbird 2.1 instalado e ativável; tema filho `themes/pslms` copiado para `themes/pslms`.
- [ ] Os 15 módulos copiados para `modules/` a partir do commit `6f92d33` (não de zip antigo).
- [ ] `var/pslms_files` criável e gravável pelo usuário do servidor web, **fora** da raiz pública.
- [ ] Variáveis de ambiente definidas (só as que for testar nesta rodada):
      `PSLMS_WEBHOOK_ENCRYPTION_KEY` (obrigatória para criar endpoint de webhook),
      `PSLMS_WHATSAPP_WEBHOOK_URL` + `PSLMS_WHATSAPP_WEBHOOK_TOKEN`,
      `PSLMS_AI_*`, `PSLMS_OAUTH_*`, `PSLMS_EXTERNAL_AUTH_PROXY_SECRET`,
      webhooks de nuvem/SMS/Matrix/conversão/plágio se forem exercitados.
- [ ] Log do PrestaShop e do PHP acessíveis durante todo o roteiro; modo debug ligado só em staging.

**Saída:** loja sobe, backoffice abre, tema filho aparece na lista de temas.

## Fase 1 — Instalação dos módulos (ordem importa)

Instale um a um, nesta ordem, conferindo após cada um que não há erro de container nem tabela faltando:

1. `pslms_core` → conferir `/pslms/core/health`
2. `pslms_identity` → `/pslms/identity/profiles`, `/pslms/identity/roles`
3. `pslms_course` → `/pslms/courses`, `/pslms/course-categories`
4. `pslms_enrolment` → `/pslms/enrolments`, `/pslms/cohorts`
5. `pslms_activities` → `/pslms/activities`
6. `pslms_grade` → `/pslms/grades`, `/pslms/grade-categories`, `/pslms/grade-items`
7. `pslms_quiz` → `/pslms/quizzes`, `/pslms/qbank-categories`, `/pslms/qbank-questions`
8. `pslms_repository` → `/pslms/repository`
9. `pslms_communication` → `/pslms/communication`
10. `pslms_media` → `/pslms/media`
11. `pslms_certificate` → `/pslms/certificates`
12. `pslms_engagement` → `/pslms/engagement`
13. `pslms_ai` → `/pslms/ai`
14. `pslms_admin` → `/pslms/admin` (aba PSLMS no menu) e `/pslms/admin/tools`
15. `pslms_api` → `/pslms/api/tokens`, `/pslms/api/webhooks`

Para cada módulo:
- [ ] Instala sem erro e aparece como instalado/ativado.
- [ ] Tabelas `ps_pslms_*` do módulo foram criadas com o prefixo da loja.
- [ ] A tela admin do módulo abre (rota Symfony registrada, Twig resolvendo).
- [ ] Um POST simples da tela funciona — isto valida CSRF do kernel admin real, ponto
      explicitamente em aberto. Se POST for recusado, registrar antes de seguir.
- [ ] Desativar e reativar um módulo qualquer não apaga dados nem quebra os demais.

**Saída:** 15/15 instalados, health do core e dashboard `/pslms/admin` sem módulo faltando.

## Fase 2 — Tema e vitrine

- [ ] Ativar tema filho PSLMS; loja continua navegável (home, categoria, produto, conta).
- [ ] `assets/css/custom.css` e `assets/js/custom.js` carregam (nomes que o PrestaShop auto-carrega).
- [ ] Minha conta (logado) mostra links **Meus cursos** e **Mensagens**; visitante não vê.
- [ ] Produto comum (sem curso vinculado) não mostra widget de curso nem quebra a página.

**Saída:** vitrine íntegra com o tema filho.

## Fase 3 — Curso vendável (o caminho do dinheiro)

- [ ] Criar categoria de curso, curso com slug acentuado no título (conferir slug limpo),
      seção, carga horária e dias de acesso.
- [ ] Criar produto **virtual** no PrestaShop e vincular ao curso em `/pslms/courses/{id}/products`.
- [ ] Página do produto mostra o widget do curso (hook `displayProductAdditionalInfo`).
- [ ] Comprar com pagamento que aprova: pedido pago dispara `actionValidateOrder` e cria
      matrícula ativa **uma única vez**.
- [ ] Reprocessar o mesmo pedido em `/pslms/enrolments/reprocess-order`: não duplica matrícula
      nem estende o acesso duas vezes.
- [ ] Pedido não pago **não** libera o curso.
- [ ] Aluno logado vê o curso em `meus-cursos` e abre `meus-cursos/{slug}`.
- [ ] Outro cliente, sem matrícula, não acessa o curso nem por URL direta.
- [ ] Matrícula manual, autoinscrição por chave (`meus-cursos/autoinscricao`), coorte e
      suspender/cancelar funcionam no admin; suspenso perde acesso na hora.

**Saída:** compra → matrícula → acesso funciona de ponta a ponta, com os negativos provados.
Se esta fase falhar, nada depois importa comercialmente.

## Fase 4 — Aprendizagem

- [ ] Criar uma atividade de cada onda (conteúdo, choice/feedback/glossary/forum,
      assign/workshop/wiki/data, SCORM/H5P/LTI/BigBlueButton) e abrir como aluno em
      `meus-cursos/{slug}/atividades` e `.../atividade/{id}`.
- [ ] Atividade invisível não abre por URL direta para aluno; professor/manager revisa.
- [ ] Concluir atividade é idempotente e preserva a primeira data; progresso do curso bate.
- [ ] Assign: enviar texto e arquivo, professor corrige (inclusive correção em lote e
      rubrica em `/pslms/rubrics`), nota cai no gradebook.
- [ ] Quiz: banco com os tipos de questão (incl. calculated, gapselect, ordering,
      multianswer, drag/drop), tentativa, retomada de tentativa aberta, limite de
      tentativas, tempo estourado marcado como atrasado, essay corrigida à mão,
      comportamentos (adaptive/CBM/interactive) aplicando a regra de nota.
      Resposta certa só aparece depois da entrega.
- [ ] Notas em `meus-cursos/{slug}/notas`: categorias, média ponderada, item invisível fora
      do total, nota manual (override) não sobrescrita pelo sync, export CSV.
- [ ] Mídia: lista e player (`.../midias`, `.../midia/{id}`), progresso salva e retoma,
      voltar o vídeo não apaga o percentual máximo, completar a mídia completa a atividade
      vinculada; YouTube/Vimeo com marcação manual.
- [ ] Engagement: criar evento, grupo, badge e competência em `/pslms/engagement`;
      conceder badge manual e automática sem duplicar; avaliar competência.

**Saída:** aluno aprende, é avaliado e vê nota/progresso coerentes.

## Fase 5 — Arquivos e pacotes

- [ ] Upload de arquivo de curso e de entrega de aluno; executável e MIME disfarçado são recusados.
- [ ] Download em `meus-cursos/arquivo/{id}` só para matriculado/professor/dono da entrega;
      outro aluno recebe recusa. Arquivo com scan `pending`/`infected` não baixa indevidamente.
- [ ] Pacote SCORM e H5P sobem, extraem sem path traversal e lançam em
      `meus-cursos/pacote/{id}/{path}` com acesso checado; SCORM registra status/nota.
- [ ] LTI 1.1 lança assinado; BigBlueButton gera URLs assinadas de criar/entrar/gravações.
      Registrar quantas atividades ainda guardam segredo no JSON (health do admin conta).

**Saída:** nenhum arquivo de curso é público; pacote roda dentro do curso.

## Fase 6 — Comunicação

- [ ] Matrícula gera notificação na fila; dispatch envia e-mail real pelo kernel da loja
      (template `pslms_notification` html/txt) e cria mensagem interna em `meus-cursos/mensagens`.
- [ ] Preferência do aluno é respeitada; aviso essencial ignora opt-out.
- [ ] Dedupe: mesmo evento duas vezes não manda duas vezes; retry com backoff funciona.
- [ ] Lembrete de prazo de assign (48h) entra uma vez por aluno/atividade/vencimento.
- [ ] WhatsApp: com as variáveis definidas, o webhook recebe a chamada; sem elas, nada quebra
      e nenhum segredo aparece em tela/log.

**Saída:** aluno é avisado pelos canais configurados, sem duplicar.

## Fase 7 — Conclusão e certificado

- [ ] Regra de conclusão configurada (percentual de atividades, obrigatórias, nota mínima,
      quiz aprovado, mídia, dias mínimos) e status em `meus-cursos/{slug}/conclusao`
      lista o que falta antes de concluir.
- [ ] Ao cumprir tudo: conclusão registrada uma vez, evento `CourseCompleted` no outbox,
      certificado emitido (automático ou manual) sem duplicar.
- [ ] PDF baixa só para dono/professor/manager em `meus-cursos/certificados/{id}/pdf`;
      verificação pública em `certificado/{code}` mostra só o previsto, sem PDF público.
- [ ] Revogar com motivo e reemitir mantém histórico; verificação reflete o estado.

**Saída:** certificado é emitível, verificável e revogável.

## Fase 8 — API e webhooks

- [ ] Criar token em `/pslms/api/tokens` (mostrado uma vez, guardado só como hash),
      com escopos mínimos; revogar faz falhar fechado.
- [ ] Leitura: `GET /api/pslms/v1/courses`, `/courses/{id}`, atividades, matrículas,
      progresso, notas, certificados e `/reports/summary` respondem só dados da loja do token,
      paginados, sem vazar segredo, hash de chave ou caminho físico.
- [ ] Escrita idempotente: `POST /enrolments` com `Idempotency-Key` cria e notifica;
      repetir mesma chave+corpo devolve a mesma resposta sem duplicar; mesma chave com
      corpo diferente retorna 409; sem chave retorna 422. Suspender/cancelar, notificação
      e papel idem, cada um no seu escopo.
- [ ] Rate limit por token e IP permitido funcionam; log de requisição sem corpo sensível.
- [ ] Webhook: criar endpoint HTTPS (sem `PSLMS_WEBHOOK_ENCRYPTION_KEY` deve recusar,
      nunca guardar segredo em claro), entrega de teste assinada
      (`X-Pslms-Signature: sha256=HMAC(timestamp.body)`), parceiro valida assinatura e
      timestamp; falha agenda retry 1/5/15/60/240 min; entrega não marca o outbox como
      processado (não rouba evento da comunicação).
- [ ] Conferir quais eventos realmente disparam hoje: `student.enrolled`,
      `course.completed`, `certificate.issued` e teste. Os demais só após os produtores
      de outbox existirem — registrar como limitação conhecida, não como bug de staging.

**Saída:** integração externa lê, escreve idempotente e recebe webhook assinado.

## Fase 9 — Admin, privacidade e operação

- [ ] Dashboard `/pslms/admin`, busca global (mínimo 2 caracteres), relatórios CSV,
      analytics e ferramentas em `/pslms/admin/tools` (backup JSON de curso, lixeira
      arquivar/restaurar, importação CSV de matrículas idempotente).
- [ ] Privacidade: export JSON dos dados LMS do aluno e anonimização mantendo o registro
      acadêmico; registrar o que ainda não apaga (conta da loja, arquivo físico).
- [ ] Permissões de funcionário: perfil sem acesso LMS não abre telas/tokens/webhooks;
      perfil com acesso abre. Este é um ponto em aberto até provar aqui.
- [ ] Crons reais executam e registram saída:
      `pslms:enrolment:expire`, `pslms:communication:dispatch <shop_id>`,
      `pslms:grade:sync <shop_id>`, `pslms:certificate:recalculate <shop_id> <course_id>`,
      `pslms:api:webhooks:dispatch <shop_id>`.
- [ ] Health do admin: tabelas, `var/pslms_files` gravável, outbox pendente, arquivos
      pendentes de scan, segredos em JSON contados sem exibir valor.

**Saída:** operação diária roda sem botão manual e sem vazar acesso.

## Fase 10 — Negativos e multiloja

- [ ] Trocar de loja (multistore) não mistura curso, matrícula, token nem arquivo.
- [ ] Aluno de um curso não lê nota, arquivo, mídia nem certificado de outro.
- [ ] Token de uma loja não lê outra; webhook de uma loja não recebe evento de outra.
- [ ] HTML de autor com script/handler/`javascript:` é sanitizado antes de gravar e exibir.
- [ ] Desinstalar um módulo não apaga as tabelas de dados LMS.

**Saída:** isolamento provado, não presumido.

---

## Critério de "validado em staging"

Só chamar de validado quando: Fases 1–3 e 10 passarem inteiras, e as demais passarem
nos itens que forem entrar na oferta comercial. Todo item falho vira correção com
re-teste da fase inteira, não só do item.

Limitações conhecidas que staging **não** resolve (decisão/produto, não bug):
segredos LTI/BigBlueButton ainda em JSON da atividade, antivírus não configurado,
UI visual de drag/drop e de blocos, tela do aluno de calendário/badge/plano, login
externo sem tela, adaptadores nativos de nuvem, restauração completa de backup,
QR/assinatura digital no certificado, eventos de webhook além dos três ligados,
reembolso/chargeback e Pix/boleto pago depois do checkout sem automação definida.
