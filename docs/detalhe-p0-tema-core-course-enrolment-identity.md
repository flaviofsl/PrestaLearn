# P0 detalhado — tema Hummingbird filho + pslms_core, pslms_course, pslms_enrolment e pslms_identity

Data: 2026-12-14. Base conferida no código baixado: PrestaShop **9.2.2**, branch `9.2.x`, commit `6c3a2341`, Symfony FrameworkBundle `~6.4.0`, PHP `>=8.1`, em `workspace/moodle-prestashop/sources/prestashop-9.2`. Moodle de referência: **5.3.2+**, branch `MOODLE_503_STABLE`, em `workspace/moodle-prestashop/sources/moodle-5.3`. Inventário anterior: `inventario-temas-plugins-moodle-prestashop9.md`.

Decisão que vale para todo o P0: **sem retrocompatibilidade**. Nada de PrestaShop 8, tema Classic, API de plugin do Moodle, `ObjectModel`, override, `$DB`/`$CFG` global, XMLDB, SOAP ou Web Service do Moodle. Alvo único é PrestaShop 9.2 / Symfony 6.4.

Limite real da plataforma, já registrado no inventário: domínio, aplicação, infraestrutura, admin, API, Doctrine, Messenger e DI são Symfony. Tema de loja continua `config/theme.yml` + template Smarty `.tpl`. Rota Symfony de módulo em `modules/<modulo>/config/routes.yaml` é carregada no kernel admin. Na frente, o controller do PrestaShop fica como adaptador fino de rota e delega para serviço Symfony renderizando Twig, sem regra de negócio e sem Smarty dentro do LMS.

## 1. Objetivo do P0

Entregar a fundação vendável e acessível do LMS dentro da loja:

1. Loja com tema filho do Hummingbird apresentando produto-curso.
2. Admin Symfony para criar curso, vincular produto, definir formato, visibilidade e período.
3. Cliente compra o produto, pedido pago gera matrícula automática e idempotente.
4. Cliente entra na conta, vê **Meus cursos**, abre a página do curso e encontra as seções, mesmo que as atividades completas ainda sejam do P1.
5. Identidade única: quem compra é quem estuda. Sem usuário Moodle separado.
6. Matrícula manual, por coorte, meta e autoinscrição controlada, além da matrícula por pedido.
7. Base comum para os próximos módulos: disponibilidade, campos customizados, configurações, auditoria, eventos e permissões.

Fora do P0: atividades `mod` completas, quiz, notas, certificado, H5P, SCORM, fórum, relatório avançado, IA e migração de histórico do Moodle. O P0 cria curso e acesso. Conteúdo aprendível completo entra no P1 com `pslms_activities`, `pslms_quiz` e `pslms_grade`.

## 2. Arquitetura do P0

```text
themes/pslms/                         # filho do hummingbird, só vitrine e conta
modules/
  pslms_core/                         # kernel compartilhado do LMS
  pslms_course/                       # curso, seção, formato, vínculo com produto
  pslms_enrolment/                    # matrícula, coorte, expiração, hook de pedido
  pslms_identity/                     # perfil, identidade externa, papéis e voters
```

Regras iguais para os quatro módulos:

- Classe principal do módulo fina, estendendo `Module` só porque o PrestaShop exige para instalar e registrar hook. Ela delega para serviço Symfony. Sem regra de negócio nela.
- Autoload PSR-4 próprio no `composer.json` do módulo.
- `config/services.yaml` com autowire e autoconfigure. Serviço público só quando o adaptador legado precisar buscar no container.
- `config/routes.yaml` só para admin Symfony, com nome de rota prefixado, por exemplo `pslms_admin_course_index`.
- Domínio em PHP puro, sem `Context`, sem `Db`, sem `ObjectModel`, sem Smarty.
- Persistência Doctrine com tabelas próprias. Leitura de produto, pedido e cliente do PrestaShop atrás de porta e adaptador, convertendo para DTO próprio.
- Command e Query dentro do módulo, handler separado, no padrão CQRS que o próprio PrestaShop usa em `src/Core/Domain`.
- Evento de domínio publicado depois da transação, para e-mail, auditoria e módulos futuros não acoplarem no fluxo principal.
- Toda tabela com `id_shop`. Multiloja não decide por contexto global escondido: o serviço recebe `shopId` explícito.
- Teste unitário do domínio sem subir a loja. Teste de integração só na borda: instalar módulo, hook de pedido, rota admin e matrícula.

Estrutura interna padrão:

```text
modules/pslms_course/
  pslms_course.php
  composer.json
  config/services.yaml
  config/routes.yaml
  src/Domain/
  src/Application/Command/
  src/Application/Query/
  src/Infrastructure/Doctrine/
  src/Infrastructure/PrestaShop/
  src/Controller/Admin/
  src/Controller/Front/
  views/templates/admin/
  views/templates/front/
  tests/Unit/
```

## 3. Tema filho do Hummingbird

### 3.1 O que foi conferido no código

- `composer.json` do core declara `prestashop/hummingbird: ^2.1` e `prestashop/classic: ~3.1.0` como pacotes externos. O repositório baixado não traz o tema da loja dentro de `themes/`, só `_core`, `_libraries` e arquivos base.
- `src/Core/Addon/Theme/Theme.php` define `DEFAULT_THEME = 'hummingbird'` e lê `parent` do `theme.yml`, mesclando atributos do tema pai.
- O tema mínimo válido de teste mostra a estrutura exigida: `config/theme.yml`, `templates/` por área, `assets/css`, `assets/js` e `preview.png`.

### 3.2 Tema-alvo

```text
themes/pslms/
  config/theme.yml
  preview.png
  assets/css/pslms.css
  assets/js/pslms.js
  templates/
    catalog/product.tpl
    customer/my-account.tpl
    _partials/lms-course-card.tpl
    _partials/lms-my-courses-link.tpl
```

`config/theme.yml` mínimo do P0:

```yaml
name: pslms
display_name: PSLMS
version: 1.0.0
parent: hummingbird
author:
  name: "TeuSoftware"
meta:
  compatibility:
    from: 9.2.0
    to: ~
  available_layouts:
    - layout-full-width
    - layout-left-column
    - layout-right-column
    - layout-both-columns
theme_settings:
  default_layout: layout-full-width
```

Não declarar compatibilidade com Classic nem com PrestaShop 8. Se o Hummingbird não estiver instalado, o tema não instala. Isso é intencional.

### 3.3 Telas do tema no P0

| Tela | Template | O que muda | Quem fornece o dado |
|---|---|---|---|
| Produto-curso | `catalog/product.tpl` | Carga horária, formato, período de acesso, pré-requisito, botão comprar normal da loja e selo já matriculado quando aplicável. | Widget do `pslms_course` via hook de produto, dado vindo de serviço Symfony. |
| Minha conta | `customer/my-account.tpl` | Entrada **Meus cursos** ao lado dos pedidos e dados pessoais. | Link para rota front do `pslms_enrolment`. |
| Card de curso | `_partials/lms-course-card.tpl` | Capa, título, status da matrícula, validade e botão acessar. | DTO de matrícula, sem consulta no template. |
| Cabeçalho e rodapé | herdado do Hummingbird | Só cor, logo e link Meus cursos quando logado. | Configuração normal da loja. |

O tema não contém regra de matrícula, não consulta tabela e não decide acesso. Ele só apresenta DTO. Se o tema trocar, o LMS continua funcionando.

### 3.4 Critério de aceite do tema

- Instala em PrestaShop 9.2 com Hummingbird presente e falha com mensagem clara sem ele.
- Produto comum continua igual ao Hummingbird.
- Produto vinculado a curso mostra os dados do curso sem quebrar preço, combinação, estoque virtual, carrinho e checkout.
- Cliente logado vê Meus cursos. Visitante não vê.
- Nenhum template do tema chama `Db`, `ObjectModel` ou serviço de domínio direto.

## 4. pslms_core

### 4.1 Responsabilidade

Kernel compartilhado dos módulos LMS. Não é módulo de tela. É a base que evita cada módulo reinventar acesso, campo customizado, configuração e auditoria.

Origem no Moodle: subsistemas comuns, `availability` com 6 condições, `customfield` com 6 tipos, `filter` com 13 filtros e regras transversais que no Moodle ficam espalhadas em `lib/`.

### 4.2 Entidades e tabelas

Prefixo real é o `_DB_PREFIX_` da loja. Abaixo uso `ps_` como exemplo.

| Tabela | Campos principais | Uso |
|---|---|---|
| `ps_pslms_setting` | `id_shop`, `name`, `value`, `updated_at` | Configuração do LMS por loja. |
| `ps_pslms_custom_field` | `id_shop`, `entity_type`, `code`, `type`, `label`, `required`, `position`, `options_json` | Definição de campo customizado de curso e perfil. Tipos P0: checkbox, date, number, select, text, textarea. |
| `ps_pslms_custom_field_value` | `id_shop`, `field_id`, `entity_id`, `value_text`, `value_number`, `value_date` | Valor do campo, com índice por entidade. |
| `ps_pslms_availability_rule` | `id_shop`, `entity_type`, `entity_id`, `rule_type`, `operator`, `payload_json`, `position` | Regra de acesso: data, conclusão, nota, grupo, agrupamento e perfil. No P0 implementar data e perfil. Conclusão e nota ficam preparadas para o P1. |
| `ps_pslms_audit_log` | `id_shop`, `actor_type`, `actor_id`, `action`, `entity_type`, `entity_id`, `payload_json`, `created_at` | Auditoria de matrícula, curso e identidade. |
| `ps_pslms_outbox_event` | `id_shop`, `event_name`, `payload_json`, `occurred_at`, `processed_at` | Evento gravado na mesma transação e publicado depois, para e-mail e integração não quebrarem a matrícula. |

### 4.3 Serviços

- `ShopContextResolver`: resolve `shopId` uma vez na borda e passa explícito para o domínio.
- `ClockInterface`: tempo testável para expiração e disponibilidade por data.
- `AvailabilityEvaluator`: recebe regra e contexto do aluno, devolve permitido ou motivo da negação.
- `CustomFieldService`: define, valida e lê campo customizado sem espalhar `options_json` pela aplicação.
- `TextFilterPipeline`: pipeline substituindo `filter` do Moodle. No P0: `urltolink`, `multilang` simplificado por idioma da loja e limpeza HTML. `tex`, `algebra`, `mathjaxloader` e `mediaplugin` ficam para quando houver conteúdo que precise.
- `AuditLogger` e `DomainEventRecorder`: gravação consistente de auditoria e outbox.
- `LmsPermission` e voters base: `COURSE_VIEW`, `COURSE_MANAGE`, `ENROLMENT_MANAGE`, `IDENTITY_MANAGE`.

### 4.4 Critério de aceite

- Regra de disponibilidade por data e perfil testada em unidade, sem banco e sem PrestaShop.
- Campo customizado inválido é recusado na aplicação, não só na tela.
- Evento de domínio não é publicado se a transação falhar.
- Nenhum outro módulo do P0 acessa tabela do core direto. Só por serviço ou Query.

## 5. pslms_course

### 5.1 Responsabilidade

Curso como entidade de aprendizagem, separado do produto como entidade comercial. Produto vende. Curso ensina. O vínculo entre os dois é explícito.

Origem no Moodle: subsistema de curso e `format` com `topics`, `weeks`, `singleactivity` e `social`. No P0, `topics` e `weeks` completos, `singleactivity` como curso de uma seção só e `social` apenas como formato reservado, sem fórum ainda.

### 5.2 Entidades e tabelas

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_course` | `id_shop`, `code`, `slug`, `title`, `summary`, `format`, `visible`, `start_at`, `end_at`, `workload_minutes`, `access_days`, `created_at`, `updated_at` | `code` e `slug` únicos por loja. Curso invisível não aparece na vitrine nem em Meus cursos, exceto para gestor. |
| `ps_pslms_course_section` | `id_shop`, `course_id`, `title`, `summary`, `position`, `visible`, `available_from` | Seção é tópico ou semana conforme o formato. Ordem é explícita, nunca pela data de criação. |
| `ps_pslms_course_product` | `id_shop`, `course_id`, `product_id`, `product_attribute_id`, `position` | Um curso pode ser vendido por mais de um produto ou combinação. Um produto pode liberar mais de um curso, para combo. Índice único por loja, curso, produto e combinação. |
| `ps_pslms_course_category` | `id_shop`, `parent_id`, `title`, `slug`, `position`, `visible` | Categoria de aprendizagem, separada da categoria comercial da loja. |
| `ps_pslms_course_category_link` | `id_shop`, `course_id`, `category_id` | Curso em uma ou mais categorias de aprendizagem. |
| `ps_pslms_course_prerequisite` | `id_shop`, `course_id`, `prerequisite_course_id` | Pré-requisito registrado no P0. Bloqueio por conclusão só quando houver progresso no P1. |

Atividade ainda não entra como tabela completa no P0. A seção nasce vazia ou com item placeholder de leitura, para validar navegação. A tabela de atividade é do `pslms_activities` no P1, já prevista para referenciar `course_id` e `section_id`.

### 5.3 Commands, Queries e rotas

Commands:

- `CreateCourseCommand`
- `UpdateCourseCommand`
- `SetCourseVisibilityCommand`
- `LinkCourseToProductCommand`
- `UnlinkCourseFromProductCommand`
- `CreateCourseSectionCommand`
- `ReorderCourseSectionsCommand`

Queries:

- `GetCourseForAdminQuery`
- `ListCoursesForAdminQuery`
- `GetCourseByProductQuery`, usada no widget do produto
- `GetCoursePageQuery`, usada na página do aluno depois de validar matrícula
- `ListCourseCategoriesQuery`

Rotas admin Symfony:

```text
GET  /admin/pslms/courses
GET  /admin/pslms/courses/new
POST /admin/pslms/courses
GET  /admin/pslms/courses/{id}/edit
POST /admin/pslms/courses/{id}
POST /admin/pslms/courses/{id}/products
POST /admin/pslms/courses/{id}/sections
POST /admin/pslms/courses/{id}/sections/reorder
```

Rota front, adaptador fino:

```text
GET /meus-cursos/{slug}     # página do curso, exige matrícula ativa
```

### 5.4 Regras

- Curso sem produto vinculado pode existir para matrícula manual e coorte. Não aparece para compra.
- Produto vinculado a curso deve ser virtual ou ter entrega digital configurada. Se não for, o admin recebe aviso bloqueante ao vincular, para não vender curso com frete físico por engano.
- `access_days` nulo significa acesso sem prazo a partir da matrícula. Preenchido, define a validade padrão que o `pslms_enrolment` aplica.
- Excluir curso com matrícula ativa é proibido. Só arquivar, com `visible = 0` e bloqueio de nova matrícula.
- Formato não muda depois que o curso tem matrícula ativa. Trocar `topics` por `weeks` com aluno dentro vira migração, não edição.

### 5.5 Critério de aceite

- Admin cria curso, cria seção, vincula produto e vê o curso na página do produto.
- Produto sem curso não mostra widget nenhum.
- Aluno sem matrícula ativa recebe acesso negado na página do curso, com motivo claro.
- Curso arquivado some da vitrine e não aceita matrícula nova, mas histórico continua consultável no admin.

## 6. pslms_enrolment

### 6.1 Responsabilidade

Quem pode acessar qual curso, desde quando, até quando, por qual origem e com qual status. É o módulo mais sensível do P0 porque liga dinheiro a acesso.

Origem no Moodle: `enrol` com 13 plugins. Destino de cada um:

| Enrol Moodle | Destino P0 |
|---|---|
| `manual` | Matrícula manual pelo admin. |
| `self` | Autoinscrição gratuita ou com chave, se o curso permitir. |
| `cohort` | Matrícula por coorte, grupo de alunos mantido no LMS. |
| `meta` | Matrícula espelhada de outro curso. |
| `category` | Regra por categoria de curso, preparada, ativação no P1 se houver demanda. |
| `guest` | Acesso visitante só a curso marcado como público, sem matrícula gravada. |
| `fee`, `paypal` | Descartados como plugin LMS. Pagamento é pedido e gateway da loja. |
| `database`, `flatfile`, `imsenterprise`, `ldap` | Fora do P0. Importação e sincronização externa entram como integração, não como método de matrícula. |
| `lti` | Fora do P0. Entra com `pslms_activities` e identidade externa. |

### 6.2 Entidades e tabelas

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_enrolment` | `id_shop`, `course_id`, `customer_id`, `method`, `status`, `source_type`, `source_id`, `order_id`, `order_detail_id`, `starts_at`, `ends_at`, `created_at`, `updated_at` | Status: `pending`, `active`, `suspended`, `expired`, `cancelled`. Índice único de idempotência por loja, curso, cliente, método e origem. |
| `ps_pslms_cohort` | `id_shop`, `code`, `title`, `visible` | Grupo de alunos para matrícula em massa. |
| `ps_pslms_cohort_member` | `id_shop`, `cohort_id`, `customer_id` | Membro único por coorte e cliente. |
| `ps_pslms_cohort_course` | `id_shop`, `cohort_id`, `course_id`, `access_days` | Curso liberado para a coorte. |
| `ps_pslms_enrolment_key` | `id_shop`, `course_id`, `key_hash`, `max_uses`, `used_count`, `expires_at` | Chave de autoinscrição guardada com hash, nunca em texto puro. |

### 6.3 Fluxo pedido pago gera matrícula

No código baixado, `classes/PaymentModule.php` dispara `Hook::exec('actionValidateOrder', ...)` ao validar o pedido, com pedido, cliente, carrinho e moeda no contexto do hook. O módulo registra só esse hook e o trata assim:

1. Hook recebe o pedido e delega imediatamente para `EnrolFromOrderCommand`. Nenhuma regra dentro do hook.
2. Handler lê os itens do pedido por porta e adaptador, sem `ObjectModel` no domínio.
3. Para cada item, busca cursos vinculados em `ps_pslms_course_product`.
4. Se o estado do pedido ainda não é pago, cria matrícula `pending` ou não cria, conforme configuração da loja. Padrão recomendado: só matricular quando pago, e tratar mudança de status em hook de status de pedido no P1 de cobrança.
5. Se pago, cria ou reativa matrícula `active`, com `starts_at` agora e `ends_at` calculado por `access_days` do curso.
6. Idempotência: reprocessar o mesmo pedido não duplica matrícula nem estende prazo duas vezes. A chave é loja, curso, cliente, método `order` e `order_detail_id`.
7. Grava auditoria e evento `StudentEnrolled` no outbox, na mesma transação.
8. E-mail de boas-vindas sai do evento, fora da transação do checkout. Falha de e-mail não desfaz matrícula nem pedido.

Reembolso e cancelamento: no P0, admin suspende ou cancela manualmente e o sistema registra motivo em auditoria. Automação por status de pedido entra logo depois do P0, com regra explícita para reembolso total, parcial e chargeback. Não improvisar isso no hook de validação.

### 6.4 Commands, Queries e rotas

Commands:

- `EnrolFromOrderCommand`
- `EnrolManuallyCommand`
- `SelfEnrolCommand`
- `EnrolCohortCommand`
- `SuspendEnrolmentCommand`
- `CancelEnrolmentCommand`
- `ExpireEnrolmentsCommand`, executado por comando Symfony agendado

Queries:

- `ListMyCoursesQuery`, para Meus cursos
- `CheckCourseAccessQuery`, devolve permitido ou motivo
- `ListEnrolmentsForAdminQuery`
- `GetEnrolmentHistoryQuery`

Rotas admin Symfony:

```text
GET  /admin/pslms/enrolments
POST /admin/pslms/enrolments/manual
POST /admin/pslms/enrolments/{id}/suspend
POST /admin/pslms/enrolments/{id}/cancel
GET  /admin/pslms/cohorts
POST /admin/pslms/cohorts
POST /admin/pslms/cohorts/{id}/members
POST /admin/pslms/cohorts/{id}/courses
```

Rotas front, adaptador fino:

```text
GET  /meus-cursos
POST /meus-cursos/autoinscricao
```

Comando Symfony:

```text
php bin/console pslms:enrolment:expire
```

Esse comando expira matrícula vencida, grava auditoria e publica evento. Agendamento é cron do servidor chamando o comando, não cron interno do Moodle nem tarefa escondida em hook.

### 6.5 Critério de aceite

- Comprar produto-curso com pagamento aprovado libera o curso em Meus cursos sem intervenção manual.
- Reprocessar o mesmo pedido, por retry ou clique duplo, não duplica matrícula.
- Pedido não pago não libera acesso.
- Matrícula vencida bloqueia a página do curso e continua visível no histórico.
- Matrícula manual e por coorte funcionam sem pedido.
- Suspender matrícula bloqueia acesso na hora, sem apagar histórico.

## 7. pslms_identity

### 7.1 Responsabilidade

Identidade única do aluno, perfil de aprendizagem e permissão. Quem compra é quem estuda.

Origem no Moodle: `auth` com 10 plugins e `profilefield` com 6 tipos. Destino:

| Auth Moodle | Destino |
|---|---|
| `manual`, `email` | Cliente PrestaShop, cadastro e login da loja. |
| `oauth2` | Autenticador Symfony ou provedor externo ligado ao cliente, P1 se houver demanda. |
| `ldap`, `shibboleth` | Integração corporativa opcional, fora do caminho crítico do P0. |
| `lti` | Identidade externa de ferramenta, junto com atividade LTI no P1. |
| `db`, `nologin`, `none`, `webservice` | Descartados. Sem usuário sombra e sem login paralelo. |

### 7.2 Entidades e tabelas

Não criar tabela de usuário LMS. O cliente da loja é a identidade.

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_identity_profile` | `id_shop`, `customer_id`, `display_name`, `bio`, `timezone`, `locale`, `created_at`, `updated_at` | Um perfil por cliente e loja. Nome de exibição pode diferir do nome de cobrança. |
| `ps_pslms_identity_external` | `id_shop`, `customer_id`, `provider`, `external_id`, `email_at_link`, `linked_at` | Vínculo com OAuth, LDAP, SAML ou LTI. Único por loja, provedor e identificador externo. |
| `ps_pslms_identity_role` | `id_shop`, `customer_id`, `role`, `course_id`, `granted_by`, `granted_at` | Papel global ou por curso. Papéis P0: `student`, `teacher`, `manager`. `course_id` nulo é papel global. |

Funcionário da loja continua sendo funcionário do PrestaShop, com perfil de backoffice. Professor que só ensina e não administra a loja é cliente com papel `teacher` no curso. Isso evita dar acesso ao admin da loja para quem só precisa corrigir atividade no futuro.

### 7.3 Serviços e permissões

- `CurrentStudentResolver`: resolve cliente logado na borda e entrega `customerId` explícito ao domínio.
- `IdentityProfileService`: cria perfil na primeira matrícula ou no primeiro acesso a Meus cursos, sem exigir formulário extra no checkout.
- `CourseRoleVoter`: decide `COURSE_VIEW`, `COURSE_TEACH`, `COURSE_MANAGE` combinando matrícula ativa, papel no curso e papel global.
- `ExternalIdentityLinker`: preparado para OAuth/LDAP/SAML/LTI, com regra de não vincular por e-mail sem confirmação do cliente logado.

Regra de acesso à página do curso, em ordem:

1. Gestor global ou professor do curso acessa para revisar.
2. Aluno com matrícula `active` e dentro do prazo acessa.
3. Curso público com acesso visitante acessa só a página de apresentação, sem progresso.
4. Qualquer outro caso é negado com motivo: sem matrícula, pendente, suspensa, expirada ou cancelada.

### 7.4 Rotas

Admin Symfony:

```text
GET  /admin/pslms/identity/profiles
GET  /admin/pslms/identity/roles
POST /admin/pslms/identity/roles
POST /admin/pslms/identity/roles/{id}/revoke
```

Front, adaptador fino:

```text
GET  /meus-cursos/perfil
POST /meus-cursos/perfil
```

### 7.5 Critério de aceite

- Cliente compra, entra com o mesmo login da loja e vê o curso. Nenhuma senha nova.
- Professor do curso acessa a página do curso sem matrícula de aluno e sem acesso ao admin da loja.
- Aluno de um curso não acessa outro curso trocando a URL.
- Perfil de aprendizagem é criado sem travar checkout nem matrícula.

## 8. Sequência de implementação do P0

1. **Tema filho do Hummingbird** instalável, com produto-curso e link Meus cursos ainda apontando para página vazia controlada.
2. **`pslms_core`** com configuração, campo customizado, disponibilidade por data e perfil, auditoria, outbox e voters base.
3. **`pslms_identity`** com perfil, papel e resolução do aluno atual.
4. **`pslms_course`** com curso, seção, categoria, vínculo com produto, admin Symfony e widget no produto.
5. **`pslms_enrolment`** com matrícula manual, coorte, autoinscrição e Meus cursos.
6. **Hook de pedido pago** com idempotência, auditoria, evento e e-mail fora da transação.
7. **Comando de expiração**, testes de integração do fluxo compra até acesso e checklist de staging.

Cada etapa entrega algo testável. Não começar por atividade, quiz ou nota antes de compra liberar acesso de forma confiável.

## 9. Testes mínimos do P0

Unidade, sem loja:

- Disponibilidade por data e perfil.
- Cálculo de `ends_at` com e sem `access_days`.
- Idempotência de matrícula por pedido.
- Voter de acesso por matrícula, papel e prazo.
- Validação de campo customizado.

Integração, com PrestaShop 9.2 real em staging:

- Instalar tema filho com Hummingbird e recusar sem ele.
- Instalar os quatro módulos na ordem, desinstalar sem apagar tabela de matrícula por engano e reinstalar.
- Criar curso, vincular produto virtual, comprar com pagamento aprovado e ver o curso em Meus cursos.
- Reprocessar o pedido e confirmar uma matrícula só.
- Comprar com pagamento pendente e confirmar que não liberou.
- Matricular manualmente, por coorte e por autoinscrição com chave.
- Expirar matrícula pelo comando e confirmar bloqueio.
- Trocar URL para curso sem matrícula e confirmar acesso negado.

## 10. Riscos e decisões que ficam abertas

- **Pagamento pendente virando pago depois:** boleto e Pix podem aprovar depois do checkout. O P0 precisa, no mínimo, de um caminho manual de reprocessar pedido no admin. Automação por mudança de status de pedido é a primeira entrega depois do P0.
- **Reembolso e chargeback:** regra comercial precisa ser decidida antes de automatizar suspensão. Reembolso total suspende, parcial pode manter, chargeback suspende e marca auditoria.
- **Produto com combinação:** curso vendido em planos diferentes deve usar combinação vinculada separadamente, com `access_days` podendo variar por vínculo em evolução futura. No P0 o prazo vem do curso.
- **Professor e gestor:** papel por curso resolve o P0. Permissão fina por atividade fica para `pslms_activities`.
- **Migração de aluno antigo do Moodle:** fora do P0. Importação de usuário, matrícula e histórico é projeto separado, com conferência por e-mail e sem senha migrada.

## 11. Definição de pronto do P0

O P0 está pronto quando, em staging com PrestaShop 9.2 e Hummingbird, um admin cria um curso, vincula a um produto, um cliente compra, paga, entra com o login da loja, vê o curso em Meus cursos, abre a página do curso com as seções, e um segundo cliente sem compra não consegue acessar. Matrícula manual, coorte, autoinscrição, suspensão e expiração também funcionam, tudo auditado e sem código legado do Moodle ou do PrestaShop dentro dos módulos.
