# Auditoria: plugins nativos do Moodle ainda não implementados no PrestaLearn

Data: 2026-12-14  
Base Moodle: 5.3.2+, 45 tipos, 327 plugins nativos, conforme inventário já feito.  
Base PrestaLearn: 13 módulos `pslms_*` mais tema filho do Hummingbird, código local validado, staging em loja real ainda pendente.

## Como ler esta auditoria

Plugin do Moodle não vira módulo PrestaShop um para um. A pergunta certa é se a capacidade existe no PrestaLearn, mesmo agrupada.

- **Implementado**: capacidade principal existe em código.
- **Parcial**: existe núcleo útil, falta parte relevante do plugin original.
- **Não implementado**: capacidade não existe ainda.
- **Substituído**: PrestaShop, Symfony ou decisão de arquitetura cobre, sem portar plugin.
- **Descartado**: fora por decisão anterior, sem retrocompatibilidade.

## Resumo executivo

O coração vendável do LMS está implementado: curso, formato, matrícula, identidade, 23 atividades, quiz com banco, nota, arquivo protegido, comunicação, mídia, admin, API, certificado e conclusão.

O que falta não é mais o núcleo. Falta profundidade de Moodle em cinco frentes:

1. **Quiz avançado**: 12 dos 18 tipos de questão, comportamentos adaptativos, import/export GIFT/XML e estatísticas do banco.
2. **Nota avançada**: rubrica, guia de correção, outcomes, penalidade por atraso, importação e relatórios completos de gradebook.
3. **Operação e conformidade**: privacidade/LGPD, política, MFA, lixeira, backup/restauração, calendário, badges, competências e plano de aprendizagem.
4. **Integrações externas**: autenticação OAuth2/LDAP/Shibboleth de verdade, repositórios em nuvem, antivírus, busca global, H5P completo, LTI 1.3 e IA.
5. **Experiência de página**: blocos/widgets do Moodle, filtros de texto ricos, editor, relatórios analíticos e ferramentas administrativas finas.

## Auditoria por tipo de plugin

| Tipo Moodle | Qtd. | Estado no PrestaLearn | O que existe | O que falta |
|---|---:|---|---|---|
| `mod` | 23 | Implementado | 21 tipos em `pslms_activities`, quiz e qbank em `pslms_quiz` | Profundidade por atividade, ver seção própria |
| `format` | 4 | Implementado | topics, weeks, singleactivity e social reservado em `pslms_course` | Social completo, renderização fina por formato |
| `enrol` | 13 | Parcial | order, manual, self, cohort, meta, category, database, flatfile, guest, imsenterprise, ldap e lti | Tela de configuração por método; fee e paypal substituídos pela loja |
| `auth` | 10 | Parcial | Cliente PrestaShop, OAuth2/OIDC por ambiente, LDAP/Shibboleth por proxy confiável e vínculo sem e-mail sozinho | Tela de login externo e provedor real do cliente; db, nologin, none e webservice descartados |
| `availability` | 6 | Parcial | Regra e avaliador no core | Ligação completa com conclusão, nota, grupo, agrupamento e perfil em toda tela |
| `customfield` | 6 | Parcial | Definição e validação checkbox, date, number, select, text e textarea | UI completa de gestão e exibição por entidade |
| `profilefield` | 6 | Parcial | Perfil de aprendizagem próprio | Campos configuráveis checkbox, datetime, menu, social, text e textarea no perfil |
| `qtype` | 18 | Parcial | 17 tipos com correção, incluindo calculated, drag/drop, gapselect, multianswer, ordering e randomsamatch | UI visual de arrastar, missingtype como marcador e profundidade por tipo |
| `qbehaviour` | 11 | Parcial | Adaptive, CBM, immediate/deferred feedback, interactive, information e manual como regra de nota | Fluxo interativo questão por questão na tela |
| `qbank` | 19 | Parcial | Categoria, questão reutilizável, import/export, tag, comentário, histórico, uso, estatística e ação em massa | UI completa do banco e campo customizado |
| `qformat` | 7 | Parcial | Import/export GIFT, Moodle XML e Aiken | blackboard_six, missingword, multianswer e xhtml legados |
| `gradereport` | 7 | Parcial | Boletim do aluno, admin, sincronização e CSV | Grader completo, history, outcomes, overview, singleview e summary |
| `gradeexport` | 4 | Parcial | CSV, TXT, XML e XLS/ODS como tabela compatível | Arquivo binário ODS/XLSX nativo |
| `gradeimport` | 3 | Implementado | Importação CSV, XML e direct por serviço | UI de upload em lote |
| `gradepenalty` | 1 | Implementado | Penalidade por dia com teto e carência | Ligação automática em toda correção |
| `gradingform` | 2 | Implementado | Rubrica e guia com UI de correção, histórico e nota no gradebook | Correção em lote por rubrica |
| `repository` | 21 | Parcial | Upload protegido, pacote SCORM/H5P e nuvem por webhook para Drive, Dropbox, OneDrive, Nextcloud, S3, WebDAV e YouTube | Adaptador nativo de cada nuvem e contentbank completo |
| `media` | 5 | Implementado | HTML5 vídeo/áudio, YouTube, Vimeo, legenda, retomada e progresso | Video.js como player alternativo, sem necessidade prática |
| `message` | 4 | Parcial | E-mail, mensagem interna, preferência e ponte WhatsApp | Push airnotifier, popup em tempo real e SMS |
| `communication` | 2 | Parcial | Matrix e customlink por webhook de provedor | Cliente Matrix nativo |
| `smsgateway` | 2 | Parcial | SMS por webhook de provedor | Adaptador nativo AWS/Modica |
| `block` | 40 | Parcial | Widget de dashboard com curso, evento, atividade recente, badge, certificado, mensagem, timeline, HTML e glossário aleatório | Configuração visual de bloco por página e blocos decorativos |
| `filter` | 13 | Parcial | Sanitização, linkify, emoticon, matemática marcada para MathJax, multilang e glossary autolink | Álgebra, code highlight e renderização MathJax na tela |
| `editor` | 2 | Substituído | Textarea e HTML sanitizado, TinyMCE da loja quando aplicável | Editor rico integrado em toda tela LMS |
| `report` | 21 | Parcial | Dashboard, busca, CSV, auditoria e analytics operacional | Relatório analítico fino por curso/aluno e insights |
| `dataformat` | 6 | Parcial | CSV e JSON pela API | Excel, ODS, PDF e HTML como exportação geral |
| `tool` | 40 | Parcial | Admin, privacidade com exportação/anonimização, backup de curso JSON, lixeira por arquivamento e importação em massa de matrícula | Política, MFA, restauração completa, upload de curso/usuário e demais ferramentas |
| `webservice` | 2 | Substituído | REST próprio versionado, token, escrita idempotente e webhook | SOAP descartado por decisão |
| `search` | 2 | Parcial | Busca admin e busca do aluno em curso matriculado, atividade e mídia | Fórum/glossário indexados, tela do aluno e motor dedicado |
| `antivirus` | 1 | Parcial | Status, bloqueio e scanner ClamAV por socket configurável | Servidor ClamAV do cliente e fila de scan |
| `contenttype` | 1 | Parcial | H5P como atividade e pacote | Content bank H5P completo, edição e reuso |
| `h5plib` | 1 | Parcial | Embed e pacote com captura xAPI | Runtime H5P completo v128 dentro da loja |
| `aiplacement` | 2 | Implementado | Assistente de curso e editor no `pslms_ai` | IA dentro de cada tela de edição |
| `aiprovider` | 7 | Parcial | OpenAI, DeepSeek, Ollama e gateway compatível | Adaptador nativo Anthropic, Gemini e Bedrock |
| `fileconverter` | 2 | Parcial | Conversão por webhook de serviço | Unoconv local e Google Drive nativo |
| `portfolio` | 3 | Parcial | Manifesto JSON de portfólio com arquivo, certificado e nota | Exportação para Flickr/Google Docs |
| `mlbackend` | 1 | Descartado | Nenhum backend ML | Python ML só como serviço externo se houver caso |
| `cachestore` | 5 | Substituído | Symfony Cache da plataforma | Configuração operacional por loja |
| `cachelock` | 1 | Substituído | Symfony Lock da plataforma | Configuração operacional por loja |
| `calendartype` | 1 | Substituído | Gregoriano é padrão | Calendário de eventos do curso ainda falta como produto |
| `theme` | 1 | Substituído | Tema filho do Hummingbird | Boost não portado por decisão |
| `paygw` | 1 | Substituído | Pagamento do PrestaShop | Gateway é módulo da loja, não LMS |
| `coursereport` | 0 | Descartado | Tipo sem plugin nativo | Nada |
| `plagiarism` | 0 | Parcial | Checagem por webhook de provedor externo | Provedor contratado e fluxo de revisão |
| `local` | 0 | Descartado | Tipo sem plugin nativo | Nada |

## Faltas detalhadas que importam

### Quiz e banco de questões

Tipos de questão ainda não implementados, 12 de 18:

- calculated, calculatedmulti e calculatedsimple;
- ddimageortext, ddmarker e ddwtos;
- description como item não avaliado do banco;
- gapselect;
- missingtype, que é marcador de questão quebrada e não precisa virar produto;
- multianswer, o cloze do Moodle;
- ordering;
- randomsamatch.

Comportamentos ainda não implementados: adaptive com e sem penalidade, deferred e immediate CBM, immediate feedback, interactive e interactive com contagem, information item e manual graded como comportamento formal. Hoje o quiz corrige ao enviar e essay espera correção manual.

Banco de questões ainda sem importação GIFT/XML, exportação, estatística de questão, histórico de versão, tag, comentário, relatório de uso e ação em massa.

### Nota

Ainda falta rubrica, guia de correção, outcomes, escala customizada completa, fórmula livre, penalidade por atraso, importação CSV/XML, exportação ODS/XLS/XML e relatórios grader, history, overview, singleview e summary no nível do Moodle. O PrestaLearn tem categoria, item, agregação, sincronização, boletim do aluno e CSV.

### Atividades, profundidade

Os 23 tipos existem, mas nem todos têm a profundidade do Moodle:

- `assign`: falta rubrica, correção em lote, anotação em PDF, envio em grupo e fluxo de correção com alocação.
- `forum`: falta assinatura por e-mail fina, avaliação entre pares, anexo completo, busca e moderação avançada.
- `lesson`: falta ramificação completa com página de questão rica e relatório por tentativa.
- `workshop`: falta alocação automática, exemplos de avaliação e cálculo avançado de nota de avaliação.
- `data`: falta preset, import/export e template avançado.
- `glossary`: falta import/export, RSS e autolink no texto.
- `wiki`: falta modo colaborativo por grupo e histórico visual completo.
- `scorm` e `imscp`: falta conformidade SCORM completa, sequenciamento e relatório SCO fino. Hoje há launch, iframe e tracking mínimo.
- `h5pactivity`: falta runtime H5P completo e content bank.
- `lti`: falta LTI 1.3 OIDC/JWT, deep linking, nota de volta e roster. Hoje há LTI 1.1 assinado.
- `bigbluebuttonbn`: falta gravação gerenciada, presença automática fina e configuração por servidor. Hoje há URL assinada de criar, entrar e gravações.
- `feedback` e `choice`: faltam relatórios analíticos e anonimato configurável fino.
- `book`: falta impressão e importação de capítulo.
- `subsection`: existe como organização, sem toda a semântica delegada do Moodle.

### Identidade, matrícula e acesso

Falta login externo funcionando por OAuth2, LDAP e Shibboleth. O vínculo de identidade externa está preparado, mas o fluxo de autenticação do provedor não está ligado.

Matrícula ainda sem category, database, flatfile, guest, imsenterprise, ldap e lti. Grupo e agrupamento de curso também não existem como domínio completo, o que afeta disponibilidade, atividade em grupo e relatório.

### Arquivos e repositórios

Falta antivírus ligado, repositório externo em nuvem, S3, WebDAV, YouTube como repositório, content bank completo, conversão de documento e portfólio do aluno. O núcleo protegido local existe.

### Comunicação

Falta push mobile, popup em tempo real, SMS, Matrix e caixa de entrada de e-mail. E-mail, mensagem interna, preferência, fila, retry e ponte WhatsApp por webhook existem.

### Blocos e experiência de página

Dos 40 blocos, só parte virou tela ou link. Ainda não existem como widget configurável: badges, blog, calendário mensal e próximos eventos, comentários, conclusão do curso, lista e resumo de curso configurável, glossário aleatório, HTML livre, plano de aprendizagem, mentorados, perfil, usuários online, arquivos privados, atividade recente, cursos e itens recentes, RSS, busca em fórum, tags e linha do tempo completa. My overview, navegação, login, configurações e cursos favoritos estão substituídos em parte pela conta do cliente e Meus cursos.

### Relatórios e ferramentas administrativas

Relatórios ainda fracos ou ausentes: uso de IA, backup, competência, conclusão analítica, log de configuração, visão geral do curso, lista de eventos, arquivos infectados, insights, log ao vivo, outline, participação, performance, progresso analítico, instâncias de questão, segurança, estatísticas, status, uso de tema e sessões de usuário.

Ferramentas ainda ausentes: presets de admin, analytics, revisão de capacidade, idioma customizado, privacidade e LGPD, transferência de banco, tipos de arquivo, https replace, instalação de addon, importação de idioma, licença, plano de aprendizagem e importação, caixa de e-mail, MFA, app mobile, monitor de evento, política, lixeira, substituição em massa, limpeza de spam, tarefa agendada visual, biblioteca de template, upload de curso e usuário em massa e tours de usuário. Ferramenta de desenvolvimento como Behat, PHPUnit, XMLDB e generator foi descartada por decisão.

### Subsistemas do Moodle que não são plugin, mas ainda faltam

- Calendário, badges, competências e grupo existem no `pslms_engagement`; falta profundidade de tela do aluno e regra automática ligada a todo evento.
- Blog, comentários e tags como sistema.
- Backup e restauração de curso.
- Importação de curso e de usuário em massa.
- Migração de dados históricos do Moodle.
- Privacidade, exportação e exclusão de dados do aluno.
- App mobile.
- Analytics e previsão de risco.

## Prioridade recomendada

### Antes de vender como LMS completo

1. Staging em loja real de tudo que já existe.
2. Antivírus ligado ou política explícita de scan.
3. Segredo LTI e BigBlueButton fora do JSON da atividade.
4. Calendário básico do curso.
5. Grupo de curso, se o cliente vende turma fechada.
6. Importação GIFT/XML de questões, se o cliente migra do Moodle.
7. Rubrica de assign, se o cliente corrige trabalho com critério.
8. Privacidade e exportação de dados do aluno.

### Depois do primeiro cliente

1. LTI 1.3 e H5P completo, conforme ferramenta do cliente.
2. OAuth2 corporativo, conforme cliente.
3. Badges e competências.
4. Relatórios analíticos.
5. Repositório em nuvem e busca global do aluno.
6. IA assistente, com custo e política de dados fechados.

### Não perseguir sem demanda

SOAP, tema Boost, ferramenta de desenvolvimento do Moodle, repositório decorativo, portfólio Flickr, ML backend como plugin e compatibilidade com API de plugin do Moodle.
