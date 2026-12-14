# Pacote mínimo antes de vender o PrestaLearn como LMS completo

Data: 2026-12-14  
Base: PrestaShop 9.2.2, Symfony 6.4, Hummingbird 2.1, 13 módulos `pslms_*`, tema filho, auditoria de plugins do Moodle 5.3.

## 1. Tese comercial

Não vender como clone do Moodle. Vender como LMS dentro da loja: curso vendido como produto, matrícula automática por pedido pago, área do aluno, atividade, quiz, nota, arquivo protegido, mídia com progresso, comunicação, certificado verificável, admin operacional, API e webhook.

A frase comercial segura é: plataforma de cursos online integrada ao PrestaShop, com venda, acesso, aprendizagem, avaliação, certificado e integração. A frase insegura é: substitui o Moodle em tudo. A auditoria mostra que profundidade de quiz, nota, competência, badge, calendário, grupo, backup e integração corporativa ainda não é paridade total.

Pacote mínimo é o conjunto que permite cobrar do primeiro cliente sem prometer o que não existe e sem operar no escuro.

## 2. Portão 0: provar em loja real

Sem staging, não há venda responsável. Código local validado não prova instalação, container, hook, rota, checkout nem e-mail.

Critérios de saída:

- Loja PrestaShop 9.2 limpa com Hummingbird 2.1 e tema filho ativo.
- Instalação dos 13 módulos na ordem documentada, sem erro de container, rota ou tabela.
- Produto virtual ligado a curso, checkout completo, pedido pago e matrícula automática.
- Aluno acessa Meus cursos, abre atividade, envia assign, faz quiz, vê nota, assiste mídia, recebe mensagem, conclui e baixa certificado.
- Admin cria curso, seção, atividade, quiz, nota, arquivo, mídia, regra de conclusão e certificado.
- Cron de expiração, comunicação, sync de nota, certificado e webhook rodando.
- E-mail transacional saindo pela loja.
- Backup da loja e restauração testada em ambiente separado.
- Log de erro limpo no fluxo feliz e nos principais fluxos de recusa.

Se esse portão falhar, o trabalho é corrigir staging, não adicionar módulo.

## 3. Portão 1: segurança operacional

Itens obrigatórios antes de aluno real pagante:

- Segredo de LTI e BigBlueButton fora do JSON da atividade, em configuração cifrada ou ambiente.
- Antivírus ligado em upload, ou política escrita de scan com quarentena e responsável. Arquivo pendente não pode virar download silencioso.
- Pasta de arquivos fora da web, permissão conferida e download só por matrícula, dono, professor ou gestor.
- CSRF conferido em todo POST admin e front sensível.
- Token de API com escopo mínimo, revogação testada e rate limit ativo.
- Webhook com chave de cifra configurada, assinatura validada por parceiro de teste e retry observado.
- Conta admin com senha forte, permissão por funcionário e, se a loja oferecer, MFA do PrestaShop ou do provedor de acesso.
- Política de reembolso ligada à matrícula: suspender, cancelar, manter acesso até o fim ou revogar certificado, por decisão comercial escrita.

## 4. Portão 2: operação do primeiro cliente

O cliente precisa operar sem depender de desenvolvedor para tarefa comum:

- Roteiro de implantação white label: loja, tema, logo, e-mail, pagamento, cron, backup e domínio.
- Manual curto do gestor: criar curso, ligar produto, matricular, corrigir assign e essay, lançar nota, emitir certificado e exportar relatório.
- Manual curto do aluno: comprar, acessar, entregar, fazer quiz, ver nota, baixar certificado e verificar código.
- Suporte com busca global do admin, auditoria, fila de notificação, saúde do sistema e relatório CSV.
- Preço, plano, limite de aluno, curso, arquivo e suporte definidos antes da proposta.
- Termo de uso, privacidade e responsabilidade por conteúdo do curso revisados.

## 5. Funcionalidades mínimas por perfil

### Aluno

- Comprar curso como produto e receber acesso sem intervenção manual.
- Ver Meus cursos, progresso, atividade, prazo, nota, mídia, mensagem e certificado.
- Entregar assign com texto ou arquivo, responder fórum, choice, feedback, glossary, wiki, workshop e data quando o curso usar.
- Fazer quiz com retomada, tempo, nota e feedback depois do envio.
- Assistir vídeo ou áudio com retomada e conclusão por percentual.
- Baixar certificado e compartilhar código de verificação.

### Professor

- Criar e organizar atividade, corrigir assign e essay, lançar nota e feedback.
- Acompanhar aluno, progresso, nota e conclusão.
- Enviar mensagem para aluno e receber aviso de entrega e prazo quando configurado.

### Gestor da escola

- Criar curso, seção, categoria, produto ligado, coorte, matrícula manual e autoinscrição.
- Configurar regra de conclusão e certificado.
- Ver dashboard, relatório, auditoria, arquivo, notificação e saúde.
- Exportar CSV de matrícula, progresso, nota, quiz, comunicação, mídia, arquivo e auditoria.

### Parceiro e integração

- API de leitura e escrita idempotente com token e escopo.
- Webhook assinado de matrícula, conclusão e certificado.
- Verificação pública de certificado sem login.

## 6. Lacunas que entram no pacote mínimo

Da auditoria, só entra antes da venda o que bloqueia confiança, operação ou promessa comercial:

1. **Staging completo** com correção dos defeitos encontrados.
2. **Segredo externo seguro** para LTI e BigBlueButton.
3. **Scan de arquivo** ligado ou quarentena explícita.
4. **Calendário básico** com prazo de assign, quiz, aula ao vivo e conclusão, se a venda falar em turma com data. Curso gravado sem data pode esperar.
5. **Privacidade do aluno** com exportação dos dados LMS e processo de exclusão ou anonimização, conforme LGPD e política da loja.
6. **Backup e restauração** testados, incluindo banco, arquivo protegido e pacote SCORM/H5P.
7. **Documentação de implantação e operação** para white label.
8. **Página comercial honesta** com o que está incluído, o que é integração e o que não é paridade com Moodle.

## 7. Lacunas condicionais, só se o cliente exigir

Não construir por antecipação. Vender como item de implantação ou fase 2:

- Grupo e agrupamento de curso, para turma fechada e atividade em grupo.
- Importação GIFT/XML de questões, para migração do Moodle.
- Rubrica e guia de correção, para avaliação com critério formal.
- OAuth2 corporativo, LDAP ou Shibboleth, para empresa com identidade central.
- LTI 1.3, H5P completo ou BigBlueButton gerenciado, conforme ferramenta contratada.
- Badges e competências, para trilha gamificada ou formação profissional.
- Repositório em nuvem, busca global do aluno e relatório analítico.
- Migração histórica de usuário, matrícula, nota e progresso do Moodle.

Cada item condicional precisa de preço, prazo e critério de aceite próprios. Não entra como favor dentro da licença.

## 8. Fora do pacote mínimo

- Paridade total com os 327 plugins do Moodle.
- SOAP, API de plugin do Moodle, tema Boost e compatibilidade com PrestaShop 8.
- App mobile nativo.
- IA assistente sem política de custo, dado e revisão humana.
- Assinatura digital ICP-Brasil.
- Marketplace de curso com repasse automático para instrutor, salvo se o modelo comercial mudar.
- Transcodificação de vídeo, DRM e streaming adaptativo próprios.

## 9. Critérios de aceite para dizer pronto para vender

- Um cliente piloto consegue vender, matricular, ensinar, avaliar, certificar e suportar aluno sem acesso ao banco.
- Fluxo de compra até certificado passa em staging e em produção controlada.
- Falha de pagamento, reembolso, matrícula expirada, arquivo infectado, token revogado e webhook com erro têm comportamento conhecido.
- Relatório CSV bate com a tela do aluno e com o admin.
- Certificado verifica publicamente e revogado aparece como revogado.
- Backup restaurado abre loja, curso, arquivo e certificado.
- Proposta comercial não promete badge, competência, grupo, calendário avançado, H5P completo, LTI 1.3, IA ou paridade total com Moodle sem item condicional contratado.

## 10. Sequência recomendada

1. Roteiro e execução de staging.
2. Correção de defeito de instalação, rota, hook, checkout, e-mail e cron.
3. Segurança operacional: segredo externo, scan, CSRF, permissão e backup.
4. Calendário básico e privacidade do aluno, se a primeira venda exigir.
5. Manual de gestor, aluno e implantação white label.
6. Piloto fechado com um cliente, preço de piloto e suporte acompanhado.
7. Só depois, item condicional que o piloto realmente pedir.

## 11. Decisões comerciais que faltam

- Modelo: licença white label, mensalidade por loja, por aluno ativo ou implantação mais suporte.
- Limite de curso, aluno, arquivo, vídeo e integração por plano.
- Quem paga hospedagem, e-mail, WhatsApp, vídeo, antivírus e suporte.
- Piloto pago ou gratuito com prazo e critério de conversão.
- Promessa pública: LMS completo para curso vendido na loja, sem alegar paridade total com Moodle.

Recomendação: vender primeiro para escola ou infoprodutor que já usa ou aceita PrestaShop, curso gravado ou híbrido simples, certificado e integração. Não vender primeiro para universidade que exige competência, grupo, calendário acadêmico, LTI 1.3, H5P completo e migração histórica do Moodle.
