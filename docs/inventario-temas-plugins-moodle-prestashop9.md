# Inventário de temas e plugins nativos — Moodle 5.3 para PrestaShop 9.2

Data: 2026-12-14. Fontes baixadas e conferidas neste ambiente:

- PrestaShop **9.2.2**, branch `9.2.x`, commit `6c3a23418e5db542fc8382050785945fdda1a12d`, 205 MB, em `workspace/moodle-prestashop/sources/prestashop-9.2`. Symfony FrameworkBundle `~6.4.0`, PHP `>=8.1`.
- Moodle **5.3.2+** (build 20261208), branch `MOODLE_503_STABLE`, commit `31c2114d7d7317918e647206b9df2bc6979cf120`, 703 MB, em `workspace/moodle-prestashop/sources/moodle-5.3`.
- O `pslms.zip` anterior foi apagado da pasta do projeto a pedido do Flavio em 2026-12-14. Este inventário parte do código real baixado, não daquele esqueleto.

## Decisão de arquitetura, sem retrocompatibilidade

Não haverá compatibilidade com API de plugin do Moodle, com PrestaShop 8, com tema Classic, com `ObjectModel`, overrides, `$DB`/`$CFG` globais, XMLDB, `version.php` de plugin ou Web Services do Moodle. Alvo único: PrestaShop 9.2 / Symfony 6.4 / PHP 8.1+.

Limite real do PrestaShop 9 que precisa ficar explícito: domínio, aplicação, infraestrutura, admin, API, comandos, Messenger, Doctrine e DI são Symfony. O tema da loja, porém, continua sendo tema PrestaShop com `config/theme.yml`, layouts e templates Smarty `.tpl`. As rotas Symfony de módulo registradas em `modules/<modulo>/config/routes.yaml` são carregadas no kernel admin; o kernel front existe, mas o roteamento front de módulo continua legado. Portanto:

1. **Vitrine e checkout:** tema novo filho do Hummingbird, templates Smarty finos só para produto-curso, conta do cliente e widgets de matrícula.
2. **Área do aluno e gestão LMS:** lógica e templates Twig em módulos Symfony. Na frente, o controller do PrestaShop fica como adaptador fino de rota e delega tudo para serviços Symfony, sem regra de negócio e sem Smarty no LMS. Se um dia exigirem front 100% Symfony sem esse adaptador, isso é um app Symfony separado compartilhando sessão e banco, não um tema PrestaShop.
3. **Entrada do módulo:** a classe principal continua estendendo `Module` porque o PrestaShop exige isso para instalar e registrar hooks. Ela deve ser fina: instalar tabelas via Doctrine/migrations próprias, registrar só hooks indispensáveis como `actionValidateOrder`, e delegar para o container Symfony.

## 1. Inventário de temas

### 1.1 PrestaShop 9.2, no código baixado

O repositório do core não traz os temas da loja dentro de `themes/`. Nessa pasta só há `_core`, `_libraries`, arquivos base e o webpack. Os temas vêm como pacotes Composer separados, declarados no `composer.json` do core:

| Tema | Origem no código baixado | Papel | Decisão |
|---|---|---|---|
| **Hummingbird 2.1** (`prestashop/hummingbird: ^2.1`) | Pacote Composer externo. `src/Core/Addon/Theme/Theme.php` define `DEFAULT_THEME = 'hummingbird'`. | Tema padrão do PrestaShop 9. | **Base única do novo tema.** Criar tema filho, sem suporte ao Classic. |
| Classic 3.1 (`prestashop/classic: ~3.1.0`) | Pacote Composer externo. | Tema legado de compatibilidade. | **Descartar.** Sem retrocompatibilidade, não testar nem manter templates para ele. |
| Admin `new-theme` | `admin-dev/themes/new-theme`, com SCSS, TypeScript, Vue e templates do backoffice. | Tema do admin Symfony, não é tema de loja. | **Não portar.** Páginas LMS de admin seguem o padrão visual e Twig do admin atual. |
| Temas de e-mail | `mails/themes`. | Templates de e-mail transacional. | Reaproveitar o mecanismo da loja para matrícula, conclusão e certificado. |
| Temas de teste | `tests/Resources/themes/minimal-valid-theme` etc. | Fixtures para testar `theme.yml`, layouts e templates. | Usar só como referência de estrutura mínima válida. |

Estrutura que um tema PrestaShop precisa ter, vista no tema mínimo válido e no validador do core: `config/theme.yml` com nome, versão, compatibilidade, layouts disponíveis e configurações, `templates/` com `.tpl` por área como `catalog`, `checkout`, `customer`, `cms`, `errors` e `_partials`, `assets/css`, `assets/js`, `preview.png` e, no tema filho, `parent: hummingbird` no `theme.yml` para herdar e sobrescrever só o necessário.

### 1.2 Moodle 5.3, no código baixado

| Tema | Origem | Estrutura | Decisão |
|---|---|---|---|
| **Boost** | Único tema nativo, `public/theme/boost`, versão `2026100500`. | `config.php`, `layout/`, `templates/` Mustache, `scss/`, `amd/`, `classes/`, `settings.php`, `lib.php`. Base Bootstrap. | **Não portar código.** Aproveitar só UX e inventário de telas: dashboard, curso, atividade, nota, perfil. Recriar no Hummingbird filho + Twig da área do aluno. |

Ou seja, de tema não há uma lista grande para migrar. Há um tema Moodle, Boost, e um tema-alvo PrestaShop, Hummingbird. O trabalho é mapear telas e componentes do Boost para o novo tema e para os widgets Twig, não converter SCSS/Mustache arquivo a arquivo.

### 1.3 Tema-alvo proposto

```text
themes/pslms/                 # filho do hummingbird, só PrestaShop 9.2
  config/theme.yml            # parent: hummingbird, layouts LMS e loja
  templates/
    catalog/product.tpl       # produto-curso: carga horária, trilha, pré-requisitos
    customer/my-account.tpl   # entrada para Meus cursos
    _partials/lms-*.tpl       # widgets finos vindos dos módulos
  assets/css/pslms.css
  assets/js/pslms.js
  preview.png
```

A área de aprendizagem em si não deve morar no tema. Tema apresenta a loja. Quem apresenta curso, lição, quiz e progresso são os módulos LMS em Twig, para o tema poder trocar sem quebrar regra de aprendizagem.

## 2. Inventário de plugins nativos do Moodle 5.3

Contagem feita a partir de `lib/components.json` do código baixado, conferindo `version.php` em cada pasta de plugin. Resultado: **45 tipos de plugin, 327 plugins nativos e 80 subsistemas** do core. Subsistema não é plugin, é parte do núcleo como curso, usuário, nota, arquivo e calendário, e também precisa ser recriado como domínio nos módulos, mas não entra nesta tabela de plugins.

A conclusão mais importante do inventário: **não criar 327 módulos PrestaShop**. Agrupar por domínio em cerca de 12 módulos LMS, com handlers e estratégias internas para cada plugin antigo. Um plugin do Moodle vira, no máximo, um handler, uma estratégia, um adaptador ou um componente dentro do módulo do seu domínio.

| Tipo Moodle | Pasta | Qtd. | Plugins nativos | Destino no PrestaShop | Decisão | Prioridade |
|---|---|---:|---|---|---|---|
| `aiplacement` | `public/ai/placement` | 2 | courseassist, editor | `pslms_ai` | Agrupar | P3 |
| `aiprovider` | `public/ai/provider` | 7 | anthropic, awsbedrock, azureai, deepseek, gemini, ollama, openai | `pslms_ai` | Agrupar | P3 |
| `antivirus` | `public/lib/antivirus` | 1 | clamav | `infra` | Substituir | P3 |
| `availability` | `public/availability/condition` | 6 | completion, date, grade, group, grouping, profile | `pslms_core` | Migrar regra | P1 |
| `qtype` | `public/question/type` | 18 | calculated, calculatedmulti, calculatedsimple, ddimageortext, ddmarker, ddwtos, description, essay, gapselect, match, missingtype, multianswer, multichoice, numerical, ordering, randomsamatch, shortanswer, truefalse | `pslms_quiz` | Migrar | P1 |
| `mod` | `public/mod` | 23 | assign, bigbluebuttonbn, book, choice, data, feedback, folder, forum, glossary, h5pactivity, imscp, label, lesson, lti, page, qbank, quiz, resource, scorm, subsection, url, wiki, workshop | `pslms_activities` | Migrar | P0 |
| `auth` | `public/auth` | 10 | db, email, ldap, lti, manual, nologin, none, oauth2, shibboleth, webservice | `pslms_identity` | Substituir em parte | P1 |
| `calendartype` | `public/calendar/type` | 1 | gregorian | `core Symfony/Intl` | Descartar plugin | P3 |
| `communication` | `public/communication/provider` | 2 | customlink, matrix | `pslms_communication` | Agrupar | P3 |
| `customfield` | `public/customfield/field` | 6 | checkbox, date, number, select, text, textarea | `pslms_core` | Migrar | P2 |
| `enrol` | `public/enrol` | 13 | category, cohort, database, fee, flatfile, guest, imsenterprise, ldap, lti, manual, meta, paypal, self | `pslms_enrolment` | Migrar regra / substituir pagamento | P0 |
| `message` | `public/message/output` | 4 | airnotifier, email, popup, sms | `pslms_communication` | Substituir | P2 |
| `block` | `public/blocks` | 40 | accessreview, activity_results, admin_bookmarks, badges, blog_menu, blog_recent, blog_tags, calendar_month, calendar_upcoming, comments, completionstatus, course_list, course_summary, feedback, globalsearch, glossary_random, html, login, lp, mentees, myoverview, myprofile, navigation, news_items, online_users, private_files, recent_activity, recentlyaccessedcourses, recentlyaccesseditems, rss_client, search_forums, selfcompletion, settings, site_main_menu, social_activities, starredcourses, tag_flickr, tag_youtube, tags, timeline | `tema + widgets Twig` | Agrupar / descartar muitos | P1/P3 |
| `media` | `public/media/player` | 5 | html5audio, html5video, videojs, vimeo, youtube | `pslms_media` | Agrupar | P2 |
| `filter` | `public/filter` | 13 | activitynames, algebra, codehighlighter, data, displayh5p, emailprotect, emoticon, glossary, mathjaxloader, mediaplugin, multilang, tex, urltolink | `pslms_core` | Agrupar | P2 |
| `editor` | `public/lib/editor` | 2 | textarea, tiny | `core PrestaShop` | Substituir | P2 |
| `format` | `public/course/format` | 4 | singleactivity, social, topics, weeks | `pslms_course` | Migrar | P0 |
| `dataformat` | `public/dataformat` | 6 | csv, excel, html, json, ods, pdf | `pslms_report` | Substituir | P2 |
| `profilefield` | `public/user/profile/field` | 6 | checkbox, datetime, menu, social, text, textarea | `pslms_identity` | Migrar | P2 |
| `report` | `public/report` | 21 | aiusage, backups, competency, completion, configlog, courseoverview, eventlist, infectedfiles, insights, log, loglive, outline, participation, performance, progress, questioninstances, security, stats, status, themeusage, usersessions | `pslms_report` | Migrar em parte | P2 |
| `coursereport` | `public/course/report` | 0 | - | `-` | Descartar | - |
| `gradeexport` | `public/grade/export` | 4 | ods, txt, xls, xml | `pslms_grade` | Agrupar | P2 |
| `gradeimport` | `public/grade/import` | 3 | csv, direct, xml | `pslms_grade` | Agrupar | P2 |
| `gradepenalty` | `public/grade/penalty` | 1 | duedate | `pslms_grade` | Migrar regra | P2 |
| `gradereport` | `public/grade/report` | 7 | grader, history, outcomes, overview, singleview, summary, user | `pslms_grade` | Migrar | P1 |
| `gradingform` | `public/grade/grading/form` | 2 | guide, rubric | `pslms_grade` | Migrar | P2 |
| `mlbackend` | `public/lib/mlbackend` | 1 | python | `serviço externo` | Descartar plugin | P3 |
| `webservice` | `public/webservice` | 2 | rest, soap | `pslms_api` | Substituir | P1 |
| `repository` | `public/repository` | 21 | areafiles, contentbank, coursefiles, dropbox, equella, filesystem, flickr, flickr_public, googledocs, local, merlot, nextcloud, onedrive, recent, s3, upload, url, user, webdav, wikimedia, youtube | `pslms_repository` | Migrar em parte | P2 |
| `portfolio` | `public/portfolio` | 3 | download, flickr, googledocs | `-` | Descartar no MVP | P3 |
| `search` | `public/search/engine` | 2 | simpledb, solr | `pslms_search` | Substituir | P2 |
| `qbank` | `public/question/bank` | 19 | bulkmove, columnsortorder, comment, customfields, deletequestion, editquestion, exportquestions, exporttoxml, history, importquestions, managecategories, previewquestion, statistics, tagquestion, usage, viewcreator, viewquestionname, viewquestiontext, viewquestiontype | `pslms_quiz` | Migrar | P1 |
| `qbehaviour` | `public/question/behaviour` | 11 | adaptive, adaptivenopenalty, deferredcbm, deferredfeedback, immediatecbm, immediatefeedback, informationitem, interactive, interactivecountback, manualgraded, missing | `pslms_quiz` | Migrar | P1 |
| `qformat` | `public/question/format` | 7 | aiken, blackboard_six, gift, missingword, multianswer, xhtml, xml | `pslms_quiz` | Agrupar | P2 |
| `plagiarism` | `public/plagiarism` | 0 | - | `-` | Descartar | - |
| `tool` | `public/admin/tool` | 40 | admin_presets, analytics, availabilityconditions, behat, brickfield, capability, cohortroles, componentlibrary, customlang, dataprivacy, dbtransfer, filetypes, generator, httpsreplace, installaddon, langimport, licensemanager, log, lp, lpimportcsv, lpmigrate, messageinbound, mfa, mobile, monitor, multilangupgrade, oauth2, phpunit, policy, profiling, recyclebin, replace, spamcleaner, task, templatelibrary, unsuproles, uploadcourse, uploaduser, usertours, xmldb | `pslms_admin` | Migrar em parte / descartar dev | P2/P3 |
| `cachestore` | `public/cache/stores` | 5 | apcu, file, redis, session, static | `Symfony Cache` | Substituir | P1 |
| `cachelock` | `public/cache/locks` | 1 | file | `Symfony Lock` | Substituir | P1 |
| `fileconverter` | `public/files/converter` | 2 | googledrive, unoconv | `serviço externo` | Agrupar | P3 |
| `contenttype` | `public/contentbank/contenttype` | 1 | h5p | `pslms_h5p` | Migrar | P2 |
| `theme` | `public/theme` | 1 | boost | `tema pslms` | Substituir | P0 |
| `local` | `public/local` | 0 | - | `-` | Descartar | - |
| `h5plib` | `public/h5p/h5plib` | 1 | v128 | `pslms_h5p` | Dependência | P2 |
| `paygw` | `public/payment/gateway` | 1 | paypal | `pagamento PrestaShop` | Descartar plugin | P0 |
| `smsgateway` | `public/sms/gateway` | 2 | aws, modica | `pslms_communication` | Agrupar | P3 |

### Notas por tipo

- **`aiplacement` (2) para `pslms_ai`:** Locais de uso de IA viram serviços/widgets Twig, não plugins.
- **`aiprovider` (7) para `pslms_ai`:** Um adaptador Symfony por provedor atrás de uma interface única.
- **`antivirus` (1) para `infra`:** ClamAV como serviço de infraestrutura, sem módulo LMS.
- **`availability` (6) para `pslms_core`:** Condições de acesso viram Specification/Policy no domínio.
- **`qtype` (18) para `pslms_quiz`:** 18 tipos viram handlers de questão, não 18 módulos.
- **`mod` (23) para `pslms_activities`:** 23 atividades viram tipos de atividade em um módulo só.
- **`auth` (10) para `pslms_identity`:** Cliente PrestaShop + autenticadores Symfony. Descartar db/nologin/none/webservice.
- **`calendartype` (1) para `core Symfony/Intl`:** Calendário gregoriano é o padrão da plataforma.
- **`communication` (2) para `pslms_communication`:** Matrix/customlink como integrações opcionais.
- **`customfield` (6) para `pslms_core`:** Campos customizados Doctrine, sem XMLDB.
- **`enrol` (13) para `pslms_enrolment`:** Matrícula é regra LMS. PayPal/fee viram pedido e pagamento do PrestaShop.
- **`message` (4) para `pslms_communication`:** Symfony Messenger/Notifier + e-mail do PrestaShop.
- **`block` (40) para `tema + widgets Twig`:** 40 blocos viram componentes de página. Não viram 40 módulos.
- **`media` (5) para `pslms_media`:** Player único HTML5/Video.js com provedores.
- **`filter` (13) para `pslms_core`:** Pipeline de texto e filtros Twig. Revisar tex/algebra.
- **`editor` (2) para `core PrestaShop`:** TinyMCE já existe no PrestaShop. Textarea é fallback.
- **`format` (4) para `pslms_course`:** topics/weeks/singleactivity/social viram estratégias de formato.
- **`dataformat` (6) para `pslms_report`:** Exportadores Symfony/Serializer: csv, excel, html, json, ods, pdf.
- **`profilefield` (6) para `pslms_identity`:** Campos de perfil ligados ao cliente, tabelas próprias.
- **`report` (21) para `pslms_report`:** Relatórios viram páginas admin Symfony com Grid. Descartar duplicados da loja.
- **`coursereport` (0) para `-`:** Tipo sem plugin nativo no código baixado.
- **`gradeexport` (4) para `pslms_grade`:** Exportação de notas.
- **`gradeimport` (3) para `pslms_grade`:** Importação de notas csv/direct/xml.
- **`gradepenalty` (1) para `pslms_grade`:** Penalidade por atraso como regra de nota.
- **`gradereport` (7) para `pslms_grade`:** Boletim, visão geral, usuário, singleview etc.
- **`gradingform` (2) para `pslms_grade`:** Rubric/guide como formulários de avaliação.
- **`mlbackend` (1) para `serviço externo`:** Python ML fora do PrestaShop, via API se necessário.
- **`webservice` (2) para `pslms_api`:** API Symfony/API Platform. Sem SOAP, sem compatibilidade com WS do Moodle.
- **`repository` (21) para `pslms_repository`:** Manter upload/local/S3/nuvem principal. Cortar Flickr/Wikimedia etc. no MVP.
- **`portfolio` (3) para `-`:** Exportação pontual, sem módulo próprio.
- **`search` (2) para `pslms_search`:** Busca da loja ou motor externo. Sem simpledb/solr como plugin.
- **`qbank` (19) para `pslms_quiz`:** Banco de questões como submódulo do quiz.
- **`qbehaviour` (11) para `pslms_quiz`:** 11 comportamentos viram estratégias de tentativa.
- **`qformat` (7) para `pslms_quiz`:** Import/export de questões.
- **`plagiarism` (0) para `-`:** Tipo sem plugin nativo, só interface no Moodle.
- **`tool` (40) para `pslms_admin`:** 40 ferramentas: manter operação, descartar behat/phpunit/xmldb/generator etc.
- **`cachestore` (5) para `Symfony Cache`:** Redis/APCu/filesystem pelo Symfony.
- **`cachelock` (1) para `Symfony Lock`:** Lock do Symfony.
- **`fileconverter` (2) para `serviço externo`:** Conversão via LibreOffice/Google como serviço.
- **`contenttype` (1) para `pslms_h5p`:** H5P como tipo de conteúdo/atividade.
- **`theme` (1) para `tema pslms`:** Boost não é portado. Novo tema filho do Hummingbird, ver seção 1.
- **`local` (0) para `-`:** Tipo sem plugin nativo, era extensão local do Moodle.
- **`h5plib` (1) para `pslms_h5p`:** Biblioteca H5P v128, não é módulo PrestaShop.
- **`paygw` (1) para `pagamento PrestaShop`:** PayPal e outros gateways são módulos de pagamento da loja.
- **`smsgateway` (2) para `pslms_communication`:** AWS/Modica atrás de Symfony Notifier.

## 3. Módulos PrestaShop alvo, estrutura Symfony

```text
modules/
  pslms_core/          # curso, disponibilidade, customfield, filter, regras comuns
  pslms_course/        # format topics/weeks/singleactivity/social, estrutura do curso
  pslms_activities/    # os 23 mod como tipos de atividade
  pslms_quiz/          # qtype, qbehaviour, qbank, qformat
  pslms_grade/         # gradereport, import, export, penalty, gradingform
  pslms_enrolment/     # enrol, matrícula por pedido, coorte, manual, self, meta
  pslms_identity/      # auth, profilefield, integração com cliente da loja
  pslms_media/         # media player, arquivos de aprendizagem
  pslms_repository/    # repository, contentbank
  pslms_h5p/           # contenttype h5p, h5pactivity, h5plib
  pslms_report/        # report, dataformat, relatórios admin
  pslms_communication/ # message, communication, smsgateway
  pslms_search/        # search substituído
  pslms_ai/            # aiplacement, aiprovider
  pslms_admin/         # tool operacional, dataprivacy, policy, mfa, recyclebin
  pslms_api/           # webservice substituído por API Symfony
```

Estrutura interna padrão de cada módulo, igual para todos:

```text
modules/pslms_course/
  pslms_course.php            # fino, só install/hooks, delega ao container
  composer.json               # autoload PSR-4 do módulo
  config/
    services.yaml             # DI Symfony, autowire
    routes.yaml               # rotas admin Symfony do módulo
  src/
    Domain/                   # entidades e regras puras, sem PrestaShop
    Application/              # Command/Query e handlers CQRS do módulo
    Infrastructure/           # Doctrine, adaptadores PrestaShop, filas
    Controller/Admin/         # controllers Symfony Twig do backoffice
    Controller/Front/         # adaptador fino de rota, renderiza Twig
  views/templates/            # Twig do LMS, sem Smarty
  tests/Unit/                 # domínio testável sem subir a loja
```

## 4. Ordem de migração sugerida

1. **Tema filho do Hummingbird** e entrada Meus cursos na conta do cliente.
2. **`pslms_core` + `pslms_course` + `pslms_enrolment` + `pslms_identity`:** curso, formato, matrícula por pedido pago e acesso. Sem isso nada vende nem libera.
3. **`pslms_activities`:** primeiro `page`, `resource`, `url`, `folder`, `label`, `book`, `lesson`, depois `assign`, `forum`, `choice`, `feedback`, `glossary`, `wiki`, `workshop`, `data`, `scorm`, `imscp`, `lti`, `bigbluebuttonbn`, `h5pactivity`, `qbank`, `quiz`, `subsection`.
4. **`pslms_quiz` + `pslms_grade`:** questões, comportamentos, banco, notas, rubricas e relatórios de nota.
5. **Widgets que substituem `block`, `filter`, `media`, `repository` e `search`.**
6. **`pslms_report`, `pslms_admin`, `pslms_api`, comunicação, H5P e IA**, nessa ordem, cortando ferramenta de desenvolvimento e plugin sem uso real.

## 5. O que fica de fora, por decisão

- Tema Classic e qualquer compatibilidade com PrestaShop 8.
- API de plugin, hooks internos, capabilities e XMLDB do Moodle. Permissão vira papel e voter Symfony ligados ao cliente e ao funcionário da loja.
- SOAP, `auth/db`, `auth/nologin`, `enrol/paypal`, `paygw/paypal` como plugin LMS. Pagamento é da loja.
- Ferramentas de desenvolvimento do Moodle como `tool/behat`, `tool/phpunit`, `tool/xmldb`, `tool/generator`.
- Blocos e repositórios decorativos ou sem demanda comprovada, como `tag_flickr`, `tag_youtube`, `flickr`, `wikimedia`, até alguém pedir com caso real.

Próximo passo natural depois deste inventário: detalhar o P0, tema filho do Hummingbird mais `pslms_core`, `pslms_course`, `pslms_enrolment` e `pslms_identity`, com tabelas Doctrine, rotas admin, hook de pedido pago e telas Twig da área do aluno, tudo contra o PrestaShop 9.2 baixado.
