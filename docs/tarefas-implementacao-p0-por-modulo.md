# Tarefas de implementação do P0 por módulo

Data: 2026-12-14. Base: PrestaShop **9.2.2** baixado em `workspace/moodle-prestashop/sources/prestashop-9.2`, Symfony 6.4, PHP 8.1+. Documento de origem: `detalhe-p0-tema-core-course-enrolment-identity.md`. Inventário de origem: `inventario-temas-plugins-moodle-prestashop9.md`.

A pasta `pslms` do esqueleto antigo foi apagada em 2026-12-14, junto com o `pslms.zip` apagado antes. Nenhuma tarefa abaixo reaproveita aquele esqueleto. Começa do zero contra o PrestaShop 9.2 baixado.

## Como usar esta lista

- Uma tarefa só entra em andamento quando as dependências dela estão concluídas.
- Tamanho é relativo: **P** pequena, **M** média, **G** grande. Não é prazo fechado.
- Toda tarefa entrega código, teste quando indicado e critério de aceite conferível em staging ou em unidade.
- Regra global do P0: sem PrestaShop 8, sem tema Classic, sem API de plugin do Moodle, sem `ObjectModel`, sem override, sem `$DB`/`$CFG` global, sem Smarty dentro do LMS. Tema de loja é Smarty fino. Admin, domínio, Doctrine, API e Twig do LMS são Symfony.
- Nome de módulo, tabela, rota e serviço segue o detalhe do P0. Se mudar nome, atualizar este documento e o detalhe no mesmo commit.

## Ordem geral

1. Tema filho do Hummingbird.
2. `pslms_core`.
3. `pslms_identity`.
4. `pslms_course`.
5. `pslms_enrolment`.
6. Integração compra até acesso, testes e staging.

---

## 1. Tema filho do Hummingbird — `themes/pslms`

### P0-TEMA-01 — Criar tema filho instalável — M
- [ ] Criar `themes/pslms/config/theme.yml` com `name: pslms`, `parent: hummingbird`, compatibilidade a partir de 9.2.0 e layouts do P0.
- [ ] Criar `preview.png`, `assets/css/pslms.css` e `assets/js/pslms.js` mínimos, com prefixo `pslms-` em classe e id.
- [ ] Não declarar compatibilidade com Classic nem com PrestaShop 8.
- Depende de: nada.
- Aceite: tema instala em PrestaShop 9.2 com Hummingbird presente, ativa sem erro e a loja continua navegável. Sem Hummingbird, a instalação falha com mensagem clara.

### P0-TEMA-02 — Produto-curso na página do produto — M
- [ ] Sobrescrever só o necessário em `templates/catalog/product.tpl`, herdando o resto do Hummingbird.
- [ ] Criar `templates/_partials/lms-course-card.tpl` recebendo DTO pronto, sem consulta e sem regra no template.
- [ ] Mostrar carga horária, formato, período de acesso, pré-requisito e selo já matriculado quando o widget informar.
- [ ] Produto sem curso vinculado não mostra nenhum bloco LMS.
- Depende de: P0-TEMA-01, P0-COURSE-06.
- Aceite: produto-curso mostra os dados, produto comum fica igual ao Hummingbird, preço, combinação, carrinho e checkout não quebram.

### P0-TEMA-03 — Entrada Meus cursos na conta do cliente — P
- [ ] Sobrescrever `templates/customer/my-account.tpl` só para incluir a entrada **Meus cursos**.
- [ ] Criar `templates/_partials/lms-my-courses-link.tpl`.
- [ ] Link visível só para cliente logado, apontando para a rota front de Meus cursos.
- Depende de: P0-TEMA-01, P0-ENROL-07.
- Aceite: visitante não vê a entrada. Cliente logado vê e chega em Meus cursos.

### P0-TEMA-04 — Revisão visual e acessibilidade do tema — P
- [ ] Conferir produto-curso e Minha conta em desktop e mobile.
- [ ] Conferir foco de teclado, contraste e texto alternativo de capa de curso.
- [ ] Remover CSS e JS não usado herdado por cópia.
- Depende de: P0-TEMA-02, P0-TEMA-03.
- Aceite: checklist visual aprovado em staging, sem erro de console nas duas telas.

---

## 2. Módulo `pslms_core`

### P0-CORE-01 — Esqueleto Symfony do módulo — M
- [ ] Criar `modules/pslms_core/pslms_core.php` fino, só instalação, desinstalação segura e registro de hook indispensável, delegando para serviço Symfony.
- [ ] Criar `composer.json` com autoload PSR-4, `config/services.yaml` com autowire e `config/routes.yaml` vazio ou só com rota de saúde admin, se necessária.
- [ ] Criar estrutura `src/Domain`, `src/Application`, `src/Infrastructure`, `src/Controller/Admin`, `tests/Unit`.
- [ ] Instalação cria tabelas do core. Desinstalação não apaga tabela com dado sem confirmação explícita.
- Depende de: nada.
- Aceite: módulo instala, ativa, desativa e reinstala em PrestaShop 9.2 sem erro e sem override.

### P0-CORE-02 — Tabelas e entidades Doctrine do core — M
- [ ] Criar entidades e mapeamento Doctrine para `ps_pslms_setting`, `ps_pslms_custom_field`, `ps_pslms_custom_field_value`, `ps_pslms_availability_rule`, `ps_pslms_audit_log` e `ps_pslms_outbox_event`, usando o prefixo real da loja.
- [ ] Toda tabela com `id_shop` e índice por loja e entidade quando aplicável.
- [ ] Criar migration ou SQL de instalação versionado e repetível.
- Depende de: P0-CORE-01.
- Aceite: instalação cria as tabelas, reinstalação não duplica nem apaga dado, consulta por loja não vaza dado de outra loja em teste de integração.

### P0-CORE-03 — Contexto de loja e relógio testável — P
- [ ] Criar `ShopContextResolver` que resolve `shopId` na borda e entrega valor explícito ao domínio.
- [ ] Criar `ClockInterface` e implementação real, injetável em teste.
- [ ] Proibir leitura de contexto global dentro de `src/Domain`.
- Depende de: P0-CORE-01.
- Aceite: teste unitário troca relógio e loja sem subir PrestaShop.

### P0-CORE-04 — Disponibilidade por data e perfil — M
- [ ] Criar `AvailabilityEvaluator` com regra de data e regra de perfil.
- [ ] Devolver permitido ou motivo de negação legível para tela e auditoria.
- [ ] Deixar conclusão e nota como tipo reservado, sem implementar regra falsa no P0.
- Depende de: P0-CORE-02, P0-CORE-03.
- Aceite: testes unitários cobrem antes, durante e depois da janela de data, e perfil que atende e não atende.

### P0-CORE-05 — Campos customizados — M
- [ ] Criar `CustomFieldService` para definir, validar, gravar e ler campo de curso e perfil.
- [ ] Tipos P0: checkbox, date, number, select, text e textarea.
- [ ] Validação na aplicação, não só no formulário.
- Depende de: P0-CORE-02.
- Aceite: campo obrigatório vazio, select fora das opções e data inválida são recusados em teste unitário e na tela admin quando ela existir.

### P0-CORE-06 — Pipeline de texto — P
- [ ] Criar `TextFilterPipeline` com limpeza HTML, link automático e seleção por idioma da loja.
- [ ] Não portar filtro do Moodle arquivo a arquivo.
- Depende de: P0-CORE-01.
- Aceite: HTML perigoso é removido, link vira link, texto comum não muda.

### P0-CORE-07 — Auditoria e outbox de eventos — M
- [ ] Criar `AuditLogger` e `DomainEventRecorder`.
- [ ] Evento gravado na mesma transação da mudança e publicado depois por processo separado ou comando.
- [ ] Falha ao publicar evento não desfaz a mudança já confirmada, mas fica registrada para reprocesso.
- Depende de: P0-CORE-02.
- Aceite: teste de integração confirma que transação com falha não publica evento e transação confirmada gera auditoria e outbox.

### P0-CORE-08 — Permissões base e voters — M
- [ ] Definir permissões `COURSE_VIEW`, `COURSE_MANAGE`, `ENROLMENT_MANAGE` e `IDENTITY_MANAGE`.
- [ ] Criar voter base reutilizável pelos outros módulos.
- [ ] Funcionário da loja e papel LMS são coisas diferentes, documentar no código.
- Depende de: P0-CORE-01, P0-ID-03.
- Aceite: teste unitário nega por padrão e permite só com papel ou matrícula válida, conforme a regra de cada módulo.

---

## 3. Módulo `pslms_identity`

### P0-ID-01 — Esqueleto Symfony do módulo — P
- [ ] Criar módulo no padrão do P0-CORE-01, com serviços, rotas admin e testes.
- [ ] Depender de `pslms_core` de forma explícita na instalação.
- Depende de: P0-CORE-01.
- Aceite: instala depois do core e recusa instalar sem ele, com mensagem clara.

### P0-ID-02 — Perfil de aprendizagem — M
- [ ] Criar tabela `ps_pslms_identity_profile`, entidade Doctrine e repositório.
- [ ] Criar `IdentityProfileService` que cria perfil na primeira matrícula ou no primeiro acesso a Meus cursos.
- [ ] Não exigir formulário extra no checkout.
- Depende de: P0-ID-01, P0-CORE-02.
- Aceite: cliente novo compra ou acessa Meus cursos e ganha perfil sem travar o fluxo. Segundo acesso reaproveita o mesmo perfil.

### P0-ID-03 — Papéis por curso e globais — M
- [ ] Criar tabela `ps_pslms_identity_role` com papel `student`, `teacher` e `manager`, global ou por curso.
- [ ] Criar `CourseRoleVoter` combinando papel, matrícula ativa e prazo.
- [ ] Professor do curso não ganha acesso ao admin da loja.
- Depende de: P0-ID-01, P0-CORE-08.
- Aceite: testes cobrem aluno matriculado, aluno expirado, professor do curso, gestor global e cliente sem relação com o curso.

### P0-ID-04 — Aluno atual e identidade externa preparada — M
- [ ] Criar `CurrentStudentResolver` entregando `customerId` explícito ao domínio.
- [ ] Criar tabela `ps_pslms_identity_external` e `ExternalIdentityLinker` sem ativar provedor externo no P0.
- [ ] Regra: não vincular identidade externa só por e-mail sem cliente logado confirmando.
- Depende de: P0-ID-02.
- Aceite: domínio recebe id explícito em teste, vínculo externo duplicado é recusado por índice único.

### P0-ID-05 — Telas admin e perfil do aluno — M
- [ ] Rotas admin Symfony: listar perfis, listar papéis, conceder papel e revogar papel.
- [ ] Rota front fina: ver e editar perfil em `/meus-cursos/perfil`, renderizando Twig.
- [ ] Toda concessão e revogação gera auditoria pelo core.
- Depende de: P0-ID-02, P0-ID-03, P0-CORE-07.
- Aceite: admin concede professor a um cliente, cliente acessa o curso como professor, admin revoga e o acesso cai.

---

## 4. Módulo `pslms_course`

### P0-COURSE-01 — Esqueleto Symfony do módulo — P
- [ ] Criar módulo no padrão do P0-CORE-01, dependendo de `pslms_core` e `pslms_identity`.
- Depende de: P0-CORE-01, P0-ID-01.
- Aceite: instala na ordem certa e recusa sem dependência.

### P0-COURSE-02 — Curso, seção e categoria — G
- [ ] Criar tabelas `ps_pslms_course`, `ps_pslms_course_section`, `ps_pslms_course_category`, `ps_pslms_course_category_link` e `ps_pslms_course_prerequisite`.
- [ ] Entidades Doctrine com `code` e `slug` únicos por loja.
- [ ] Formatos `topics`, `weeks` e `singleactivity` funcionando. `social` reservado, sem fórum.
- [ ] Curso com matrícula ativa não muda de formato e não é excluído, só arquivado.
- Depende de: P0-COURSE-01, P0-CORE-02.
- Aceite: testes de domínio cobrem slug duplicado, seção fora de ordem, curso arquivado e troca de formato bloqueada.

### P0-COURSE-03 — Commands e Queries de curso — M
- [ ] Implementar `CreateCourseCommand`, `UpdateCourseCommand`, `SetCourseVisibilityCommand`, `CreateCourseSectionCommand` e `ReorderCourseSectionsCommand`.
- [ ] Implementar `GetCourseForAdminQuery`, `ListCoursesForAdminQuery`, `GetCourseByProductQuery`, `GetCoursePageQuery` e `ListCourseCategoriesQuery`.
- [ ] Handler separado de controller, sem regra em Twig.
- Depende de: P0-COURSE-02.
- Aceite: command inválido não grava, query de página só devolve curso para quem tem acesso ou motivo de negação.

### P0-COURSE-04 — Vínculo curso e produto — M
- [ ] Criar tabela `ps_pslms_course_product` com produto e combinação.
- [ ] Implementar `LinkCourseToProductCommand` e `UnlinkCourseFromProductCommand`.
- [ ] Avisar de forma bloqueante ao vincular produto não virtual sem entrega digital.
- [ ] Permitir um curso em vários produtos e um produto liberando vários cursos.
- Depende de: P0-COURSE-02.
- Aceite: combo com dois cursos vinculado a um produto devolve os dois cursos na query por produto. Produto físico sem entrega digital é recusado.

### P0-COURSE-05 — Admin Symfony de cursos — G
- [ ] Rotas admin: listar, criar, editar curso, vincular produto, criar seção e reordenar seção.
- [ ] Formulário Symfony com validação de slug, período, carga horária e `access_days`.
- [ ] Tela mostra matrícula ativa antes de permitir arquivar.
- Depende de: P0-COURSE-03, P0-COURSE-04.
- Aceite: admin cria curso completo pelo backoffice, sem tocar em banco e sem tela legada.

### P0-COURSE-06 — Widget no produto e página do curso — M
- [ ] Widget de produto entregando DTO para o tema, via hook fino.
- [ ] Página front `/meus-cursos/{slug}` com adaptador fino e template Twig, listando seções.
- [ ] Acesso negado mostra motivo: sem matrícula, pendente, suspensa, expirada ou cancelada.
- Depende de: P0-COURSE-03, P0-ID-03, P0-ENROL-04.
- Aceite: aluno matriculado abre o curso e vê seções. Cliente sem matrícula recebe negação clara trocando a URL.

---

## 5. Módulo `pslms_enrolment`

### P0-ENROL-01 — Esqueleto Symfony do módulo — P
- [ ] Criar módulo no padrão do P0-CORE-01, dependendo de core, identity e course.
- Depende de: P0-CORE-01, P0-ID-01, P0-COURSE-01.
- Aceite: instala na ordem certa e registra só hooks indispensáveis.

### P0-ENROL-02 — Matrícula, coorte e chave — G
- [ ] Criar tabelas `ps_pslms_enrolment`, `ps_pslms_cohort`, `ps_pslms_cohort_member`, `ps_pslms_cohort_course` e `ps_pslms_enrolment_key`.
- [ ] Status `pending`, `active`, `suspended`, `expired` e `cancelled`.
- [ ] Índice único de idempotência por loja, curso, cliente, método e origem.
- [ ] Chave de autoinscrição guardada com hash.
- Depende de: P0-ENROL-01, P0-COURSE-02, P0-ID-02.
- Aceite: matrícula duplicada pela mesma origem é recusada ou reaproveitada conforme a regra, nunca duplicada em silêncio.

### P0-ENROL-03 — Regras de prazo e acesso — M
- [ ] Calcular `starts_at` e `ends_at` a partir de `access_days` do curso.
- [ ] `access_days` nulo significa sem prazo.
- [ ] Implementar `CheckCourseAccessQuery` com motivo de negação.
- Depende de: P0-ENROL-02, P0-CORE-03, P0-CORE-04.
- Aceite: testes cobrem sem prazo, com prazo, vencida hoje, suspensa e cancelada.

### P0-ENROL-04 — Matrícula manual, coorte, meta e autoinscrição — G
- [ ] Implementar `EnrolManuallyCommand`, `EnrolCohortCommand` e `SelfEnrolCommand`.
- [ ] Meta espelha matrícula de outro curso sem duplicar em reprocesso.
- [ ] Autoinscrição respeita chave, limite de uso, validade e visibilidade do curso.
- [ ] Toda matrícula gera auditoria e evento.
- Depende de: P0-ENROL-02, P0-ENROL-03, P0-CORE-07.
- Aceite: cada método matricula uma vez, reprocesso não duplica, chave vencida ou esgotada é recusada.

### P0-ENROL-05 — Hook de pedido pago — G
- [ ] Registrar `actionValidateOrder` com hook fino delegando para `EnrolFromOrderCommand`.
- [ ] Ler itens do pedido por porta e adaptador, sem `ObjectModel` no domínio.
- [ ] Só liberar acesso com pedido pago. Pedido pendente não libera.
- [ ] Idempotência por loja, curso, cliente, método `order` e `order_detail_id`.
- [ ] E-mail de boas-vindas pelo evento do outbox, fora da transação do checkout.
- Depende de: P0-ENROL-04, P0-COURSE-04, P0-CORE-07.
- Aceite: compra aprovada libera curso, reprocessar o mesmo pedido mantém uma matrícula, pagamento pendente não libera, falha de e-mail não desfaz matrícula.

### P0-ENROL-06 — Suspensão, cancelamento e expiração — M
- [ ] Implementar `SuspendEnrolmentCommand` e `CancelEnrolmentCommand` com motivo em auditoria.
- [ ] Criar comando Symfony `pslms:enrolment:expire` para expirar vencidas.
- [ ] Documentar agendamento por cron do servidor.
- Depende de: P0-ENROL-03.
- Aceite: suspender bloqueia na hora, cancelar mantém histórico, comando expira só vencida e pode rodar duas vezes sem efeito colateral.

### P0-ENROL-07 — Meus cursos e admin de matrículas — G
- [ ] Rota front `/meus-cursos` listando matrícula ativa, pendente, suspensa, expirada e cancelada com status claro.
- [ ] Rota front de autoinscrição.
- [ ] Rotas admin Symfony: listar matrículas, matricular manualmente, suspender, cancelar, gerenciar coorte, membro e curso da coorte.
- [ ] Reprocesso manual de pedido no admin, para boleto e Pix aprovados depois do checkout.
- Depende de: P0-ENROL-04, P0-ENROL-05, P0-ENROL-06.
- Aceite: aluno vê só os próprios cursos, admin encontra matrícula por cliente, curso e pedido, reprocesso manual libera pedido pago sem duplicar.

---

## 6. Integração, testes e staging

### P0-INT-01 — Instalação completa em staging — M
- [ ] Subir PrestaShop 9.2 limpo com Hummingbird em staging.
- [ ] Instalar tema filho e os quatro módulos na ordem documentada.
- [ ] Registrar versão, commit e configuração usada no teste.
- Depende de: P0-TEMA-01, P0-CORE-01, P0-ID-01, P0-COURSE-01, P0-ENROL-01.
- Aceite: ambiente reproduzível por outra pessoa seguindo o roteiro, sem passo manual escondido.

### P0-INT-02 — Fluxo compra até acesso — G
- [ ] Criar curso, seção, produto virtual vinculado e cliente de teste.
- [ ] Comprar com pagamento aprovado, entrar com login da loja, abrir Meus cursos e página do curso.
- [ ] Repetir com pagamento pendente e com cliente sem compra.
- Depende de: P0-TEMA-02, P0-TEMA-03, P0-COURSE-05, P0-COURSE-06, P0-ENROL-05, P0-ENROL-07.
- Aceite: definição de pronto do P0 demonstrada em staging, com evidência registrada.

### P0-INT-03 — Suíte mínima automatizada — M
- [ ] Rodar testes unitários de core, identity, course e enrolment.
- [ ] Rodar testes de integração de instalação, hook de pedido, idempotência e acesso negado.
- [ ] Falha de teste bloqueia entrega do P0.
- Depende de: todas as tarefas de módulo.
- Aceite: suíte verde em ambiente limpo, com comando único documentado.

### P0-INT-04 — Checklist de entrega e riscos abertos — P
- [ ] Conferir reembolso, chargeback, Pix e boleto aprovados depois, produto com combinação e migração de aluno antigo como itens fora do P0 ou primeira entrega seguinte.
- [ ] Registrar decisão comercial pendente sem travar o P0 técnico.
- [ ] Atualizar inventário, detalhe do P0 e esta lista se algum nome ou regra mudar na implementação.
- Depende de: P0-INT-02, P0-INT-03.
- Aceite: entrega do P0 com lista explícita do que ficou fora e qual é a próxima tarefa.

---

## Resumo por módulo

| Bloco | Tarefas | Entrega principal |
|---|---:|---|
| Tema `pslms` | 4 | Vitrine de curso e entrada Meus cursos no Hummingbird filho |
| `pslms_core` | 8 | Disponibilidade, campo customizado, auditoria, outbox e permissão base |
| `pslms_identity` | 5 | Perfil, papel por curso e identidade única da loja |
| `pslms_course` | 6 | Curso, seção, formato, vínculo com produto e admin Symfony |
| `pslms_enrolment` | 7 | Matrícula por pedido, manual, coorte, autoinscrição, expiração e Meus cursos |
| Integração | 4 | Staging, fluxo compra até acesso, testes e checklist |
| **Total** | **34** | P0 pronto para o P1 de atividades, quiz e notas |
