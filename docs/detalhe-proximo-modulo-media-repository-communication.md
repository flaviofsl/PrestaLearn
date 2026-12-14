# Próximo módulo: media, repository ou communication

Data: 2026-12-14. Estado atual: P0, activities ondas 1 a 4, grade e quiz implementados e no GitHub em `flaviofsl/PrestaLearn`, validação local PHP/PHPUnit passando, instalação em staging PrestaShop 9.2 ainda pendente.

## Comparação direta

| Módulo | O que destrava | Dependência que resolve hoje | Risco se fizer agora | Valor para vender curso |
|---|---|---|---|---|
| `pslms_repository` | Upload de arquivo, pacote SCORM/H5P descompactado, anexo de assign, resource e folder sem URL externa | É a dívida registrada nas ondas 1, 3 e 4: tudo por URL porque upload não existia | Médio: segurança de upload, antivírus, armazenamento e permissão de download precisam nascer certos | Alto: professor sobe material sem hospedar fora, aluno entrega arquivo de verdade |
| `pslms_communication` | E-mail transacional de matrícula, aviso de nota, lembrete de prazo, mensagem interna e ponte com inbox WhatsApp da TeuSoftware | Welcome de matrícula e aviso de nota hoje são evento sem envio | Baixo a médio: fila, template e descadastro; WhatsApp depende de regra comercial já discutida no inbox | Alto: reduz suporte e abandono, mas não destrava conteúdo |
| `pslms_media` | Player de vídeo/áudio com progresso, embed controlado, legenda, thumbnail e transcodificação | Vídeo hoje entra como page ou URL, sem progresso de reprodução | Alto se incluir transcodificação e streaming adaptativo; baixo se for só player e progresso | Médio: melhora experiência, mas curso já funciona sem ele |

## Recomendação

Fazer `pslms_repository` primeiro, `pslms_communication` em seguida e `pslms_media` por último, começando media só com player e progresso, sem transcodificação própria.

Motivo: repository fecha a maior dívida funcional aberta. Sem ele, SCORM e H5P dependem de pacote hospedado fora, assign não recebe arquivo e resource/folder são lista de link. Communication é o segundo porque matrícula e nota sem aviso geram suporte, e a TeuSoftware já tem o inbox WhatsApp como produto vizinho. Media é experiência, não fundação.

## pslms_repository detalhado

### Escopo da primeira versão

- Upload por admin e professor para material de curso, e por aluno para entrega de assign.
- Armazenamento local fora da raiz pública, com download por controlador que confere matrícula, papel e dono do arquivo. Nada de link direto adivinhável para arquivo de curso pago.
- Validação por extensão e MIME real, limite de tamanho por loja e por contexto, nome de arquivo saneado e hash SHA-256 para deduplicar conteúdo igual.
- Antivírus como porta: primeira versão registra estado `pending`, `clean` ou `infected` e bloqueia download de arquivo não limpo quando houver scanner configurado. Sem scanner, arquivo de aluno fica visível só para professor e gestor até decisão explícita da loja. Não fingir que varreu.
- Pacote SCORM e H5P: upload do zip, descompactação segura sem path traversal, leitura do manifesto SCORM `imsmanifest.xml` para achar o launch, e registro do caminho servido para activities usar sem URL externa.
- Biblioteca de arquivos do curso: listar, reutilizar em resource/folder/page e apagar só quando nenhum uso ativo apontar para o arquivo.
- Uso registrado por contexto: curso, atividade, entrega de assign, aluno dono quando for entrega.

### Modelo

| Tabela | Campos principais | Regra |
|---|---|---|
| `ps_pslms_file` | `id_shop`, `course_id`, `owner_customer_id`, `context`, `original_name`, `stored_name`, `mime_type`, `size_bytes`, `sha256`, `scan_status`, `created_at` | Arquivo físico fora da web root. `context`: `course_material`, `assign_submission`, `scorm_package`, `h5p_package`, `general`. |
| `ps_pslms_file_usage` | `id_shop`, `file_id`, `activity_id`, `course_id`, `usage_type` | Impede apagar arquivo em uso e permite reutilizar. |
| `ps_pslms_package` | `id_shop`, `activity_id`, `file_id`, `type`, `launch_path`, `manifest_json`, `extracted_path` | `type`: `scorm` ou `h5p`. Launch resolvido do manifesto, não digitado pelo professor. |

### Regras de segurança

- Extensão executável nunca entra: `php`, `phtml`, `phar`, `exe`, `sh`, `bat`, `js` como arquivo solto de material, salvo dentro de pacote SCORM/H5P descompactado e servido como conteúdo estático do pacote, nunca executado pelo servidor.
- Descompactação recusa caminho absoluto, `..`, link simbólico e arquivo acima do limite total do pacote.
- Download confere loja, matrícula ativa ou papel, dono em entrega de aluno e estado de varredura. Professor vê entrega da turma, aluno só a própria.
- Token de download de curta duração para player e pacote, para não expor caminho físico nem permitir compartilhamento permanente de material pago.
- Toda exclusão é lógica primeiro, física depois por rotina, com auditoria.

### Integração com o que já existe

- `resource` e `folder` passam a aceitar `file_id` além de URL.
- `assign` passa a aceitar arquivo enviado além de URL, gravando `file_id` na entrega.
- `scorm`, `imscp` e `h5pactivity` passam a aceitar pacote enviado, resolvendo `launch_url` interno pelo repository.
- Grade e quiz não mudam.

### Fora da primeira versão

Repositório externo tipo Google Drive, Dropbox, YouTube e Wikimedia como fonte, edição colaborativa de documento, versionamento de arquivo e CDN. Fonte externa volta se professor pedir importação real, não por paridade com os 21 `repository` do Moodle.

## pslms_communication em seguida

Escopo enxuto: fila de notificação com template por evento, e-mail transacional primeiro, mensagem interna simples e ponte opcional para o inbox WhatsApp da TeuSoftware usando a regra comercial já discutida de tarifa Meta paga pelo cliente na própria WABA. Eventos: matrícula criada, prazo de assign próximo, nota lançada, quiz corrigido, tópico de fórum respondido e conclusão de curso quando certificado existir. Preferência do aluno por canal e descadastro de aviso não essencial. Sem campanha de marketing dentro do LMS, isso é produto de marketing, não comunicação de curso.

## pslms_media por último

Primeira versão só player: vídeo e áudio hospedados ou embed permitido, progresso de reprodução gravado por aluno, retomada de onde parou, legenda WebVTT e marcação de conclusão por percentual assistido. Transcodificação, streaming adaptativo e DRM ficam fora até haver volume que justifique custo de infraestrutura. Quem precisar de proteção forte de vídeo usa provedor especializado integrado, não player caseiro.

## Ordem sugerida de execução

1. `pslms_repository` com upload, download protegido e pacote SCORM/H5P.
2. Ligar repository em resource, folder, assign, scorm, imscp e h5pactivity.
3. `pslms_communication` com e-mail de matrícula, nota e prazo.
4. `pslms_media` com player e progresso.
5. Só depois certificado, relatório avançado e API pública, porque dependem de conclusão e comunicação prontas.
