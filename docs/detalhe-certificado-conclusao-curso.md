# Detalhe de certificado e conclusão de curso

Data: 2026-12-14  
Base: PrestaShop 9.2.2, Symfony 6.4, Hummingbird 2.1, tema filho `pslms`  
Estado atual: core, identity, course, enrolment, activities, grade, quiz, repository, communication, media, admin e api de leitura implementados em código, validação local feita, staging em loja real ainda pendente.

## 1. Decisão central

Conclusão de curso é regra de domínio, certificado é documento emitido a partir dela. Não misturar os dois.

O aluno conclui quando cumpre a regra configurada no curso. O certificado nasce depois, com código público de verificação, dados congelados no momento da emissão e PDF gerado a partir de modelo. Se a regra mudar depois, certificado já emitido não muda sozinho. Se nota for corrigida depois, a escola decide revogar e reemitir, com auditoria.

Módulo proposto: `pslms_certificate`, dono da regra de conclusão, do registro de conclusão, do modelo de certificado, da emissão, da verificação pública e da revogação.

## 2. Regra de conclusão

Cada curso tem uma regra, configurável no admin, com combinação simples e previsível. Nada de fórmula livre estilo Moodle na primeira versão.

Critérios possíveis, todos opcionais, combinados com E lógico:

- percentual mínimo de atividades concluídas entre as atividades visíveis e concluíveis;
- atividades obrigatórias específicas concluídas;
- nota final mínima do curso no `pslms_grade`;
- quiz obrigatório aprovado, quando o curso tiver quiz marcado como requisito;
- mídia obrigatória assistida até o percentual do item;
- tempo mínimo de acesso desde a matrícula, em dias, para curso que exige permanência;
- aprovação manual de professor ou gestor, para curso com avaliação humana fora do sistema.

Padrão sugerido para curso novo: 100 por cento das atividades concluíveis e nota final mínima desligada. Curso livre pode desligar tudo e concluir por botão do aluno apenas se a escola permitir conclusão manual pelo aluno.

Regra precisa ser legível na tela do aluno: o que falta, quanto já cumpriu e qual critério bloqueia. Conclusão invisível gera suporte.

## 3. Cálculo e registro

O cálculo lê por contrato de tabela:

- `pslms_activity` e `pslms_activity_completion` para atividade;
- `pslms_grade_grade` e item de nota para nota final, usando a mesma agregação do grade;
- `pslms_quiz_attempt` para quiz aprovado;
- `pslms_media_progress` para mídia;
- `pslms_enrolment` para matrícula ativa e data de início.

Quando o aluno cumpre a regra pela primeira vez, grava `pslms_course_completion` com loja, curso, aluno, matrícula, data de conclusão, percentual de atividade, nota final no momento, regra usada em JSON e origem do cálculo. Registro é idempotente por loja, curso e aluno. Recalcular não duplica nem muda a primeira data sem ação administrativa.

Gatilhos de recálculo:

- atividade concluída;
- nota lançada ou sincronizada;
- quiz corrigido;
- mídia concluída;
- comando de recálculo em lote para curso inteiro;
- botão no admin para aluno específico, auditado.

Como os módulos se integram por tabela e outbox, o certificado consome evento e também aceita recálculo manual. Não depender só de evento perdido.

Ao concluir, emite evento `CourseCompleted` no outbox do core. Comunicação avisa aluno, API futura entrega webhook, admin passa a contar conclusão real.

## 4. Certificado

### 4.1 Emissão

Certificado pode ser emitido automaticamente ao concluir ou manualmente pelo admin, conforme configuração do curso. Automático é o padrão para curso vendido online. Manual serve para curso com conferência humana.

Cada emissão grava:

- código público único, curto o bastante para digitar e longo o bastante para não adivinhar;
- loja, curso, aluno e conclusão ligada;
- nome do aluno congelado, título do curso congelado, carga horária, data de conclusão e data de emissão;
- nota final quando a escola quiser mostrar;
- modelo usado e versão do modelo;
- status emitido, revogado ou substituído;
- hash do PDF gerado quando houver arquivo salvo.

Nome congelado importa: se o aluno trocar nome no cadastro depois, certificado antigo continua como foi emitido. Correção de nome vira reemissão auditada, não edição silenciosa.

### 4.2 Modelo e PDF

Modelo por loja e opcionalmente por curso, com campos variáveis:

- nome do aluno;
- curso;
- carga horária;
- data de conclusão e emissão;
- nota final opcional;
- código de verificação;
- URL pública de verificação;
- nome da escola, logo e assinatura em imagem;
- texto livre de rodapé.

Primeira versão com modelo HTML simples convertido para PDF no servidor, paisagem A4, sem editor visual arrastar e soltar. Editor visual é produto separado e atrasa o ciclo do aluno.

PDF pode ser gerado sob demanda e guardado no `pslms_repository` como arquivo protegido do aluno, ou regenerado a partir dos dados congelados. Guardar arquivo emitido é melhor para prova histórica. Regenerar é mais simples, mas mudança de modelo altera documento antigo se não houver versão congelada.

### 4.3 Verificação pública

Página pública sem login: `/certificado/{codigo}`.

Mostra apenas o necessário para validar:

- válido, revogado ou substituído;
- nome do aluno;
- curso;
- carga horária;
- data de conclusão e emissão;
- escola emissora.

Não mostra e-mail, documento, nota por atividade, progresso nem dado de pagamento. Código errado devolve não encontrado sem revelar existência de outro certificado.

QR Code no PDF aponta para a mesma URL pública. QR é conveniência, código digitável continua sendo a fonte.

### 4.4 Revogação e reemissão

Revogar exige motivo e grava auditoria. Certificado revogado continua verificável como revogado, não some.

Reemitir cria novo código ligado ao anterior como substituído. Aluno baixa sempre o certificado vigente em Meus cursos. Admin vê histórico completo.

Motivos comuns: nome errado, nota corrigida, fraude, conclusão anulada, modelo errado.

## 5. Telas

### Aluno

- Na página do curso: progresso, critérios faltantes e estado de conclusão.
- Em Meus cursos: selo de concluído e botão baixar certificado quando emitido.
- Página de certificados do aluno: lista, download e código de verificação.

### Admin

- Configurar regra de conclusão por curso.
- Lista de conclusões por curso com percentual, nota, data e certificado.
- Recalcular curso ou aluno.
- Emitir, revogar e reemitir certificado com motivo.
- Configurar modelo da loja e modelo específico do curso.
- Relatório de conclusão e certificado no `pslms_admin`.

### Público

- Verificação por código e QR Code, sem login, com resposta mínima.

## 6. Tabelas novas

- `pslms_completion_rule`: loja, curso, percentual de atividade, nota mínima, dias mínimos, aprovação manual, conclusão pelo aluno, emissão automática, critérios obrigatórios em JSON.
- `pslms_course_completion`: loja, curso, aluno, matrícula, concluído em, percentual, nota final, regra em JSON, origem.
- `pslms_certificate_template`: loja, curso opcional, nome, HTML do modelo, versão, ativo.
- `pslms_certificate`: loja, curso, aluno, conclusão, código público, dados congelados, modelo e versão, status, motivo de revogação, arquivo do PDF, hash, emitido em, revogado em, substituído por.

## 7. Integrações

- `pslms_communication`: evento `CourseCompleted` e `CertificateIssued` com template padrão, e-mail e mensagem interna. WhatsApp só se a escola configurar canal e custo estiver resolvido.
- `pslms_admin`: dashboard ganha conclusão e certificado emitido, relatório CSV e tarefa de recálculo.
- `pslms_api`: leitura de conclusão e certificado por escopo novo `certificates:read`, webhook `course.completed` e `certificate.issued` na etapa de escrita e webhook.
- `pslms_repository`: PDF guardado como arquivo protegido, download só do dono, professor e gestor. Verificação pública não baixa PDF sem código válido e decisão da escola.
- Produto e pedido: certificado não depende de pedido depois da matrícula válida. Reembolso posterior é decisão comercial, revogação não deve ser automática sem regra explícita da loja.

## 8. Segurança e privacidade

- Código público gerado com aleatoriedade forte, sem sequência previsível.
- Verificação pública com rate limit para evitar varredura de código.
- PDF do aluno protegido por matrícula e dono, igual arquivo do repository.
- Dado congelado mínimo, sem documento pessoal no certificado salvo se a escola exigir e houver base legal.
- Revogação e reemissão sempre auditadas.
- Modelo HTML sanitizado, sem script, sem URL externa arbitrária em tempo de geração.

## 9. Fora da primeira versão

- Assinatura digital ICP-Brasil.
- Editor visual de certificado.
- Blockchain, NFT ou registro externo.
- Certificado por atividade isolada.
- Reconhecimento de crédito entre cursos.
- Validade e renovação automática de certificado profissional.

Assinatura digital pode entrar depois como provedor externo, sem mudar regra de conclusão nem código de verificação.

## 10. Ordem de implementação

1. Regra de conclusão e cálculo com registro idempotente.
2. Tela do aluno mostrando critério faltante e conclusão.
3. Emissão automática e manual com código público.
4. Modelo HTML simples e PDF A4 paisagem.
5. Verificação pública e QR Code.
6. Revogação, reemissão e histórico.
7. Comunicação, admin, relatório e API de leitura de certificado.
8. Comando de recálculo em lote e tarefa no admin.

## 11. Critérios de aceite

- Aluno que cumpre a regra conclui uma única vez, com data preservada em recálculo.
- Aluno que não cumpre vê exatamente o critério faltante.
- Nota, atividade, quiz e mídia contam pela mesma fonte que o aluno vê.
- Certificado emitido congela nome, curso, carga e datas.
- Código público valida sem login e não vaza dado pessoal desnecessário.
- Certificado revogado aparece como revogado, reemitido substitui sem apagar histórico.
- PDF baixa só para dono, professor e gestor.
- Comunicação avisa conclusão e emissão sem duplicar em recálculo.

## 12. Decisões que ficam para o Flavio

- Certificado automático ao concluir é padrão do white label ou cada escola liga manualmente?
- Nota final aparece no certificado ou fica só no boletim?
- Carga horária é obrigatória para emitir?
- PDF público pela verificação ou só validação de dados, com download apenas logado?
- Reembolso revoga certificado automaticamente ou exige ação da escola?

Recomendação: emissão automática ligada, nota fora do certificado por padrão, carga horária obrigatória quando o curso promete certificado, verificação pública mostrando dados mínimos sem download público do PDF e revogação por reembolso apenas com ação auditada da escola.
