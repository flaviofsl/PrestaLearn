# pslms_certificate

Conclusao de curso e certificado para PrestaShop 9.2 / Symfony 6.4: regra por curso com percentual de atividade, atividade obrigatoria, nota minima, quiz aprovado, midia concluida, dias minimos e aprovacao manual; registro de conclusao idempotente; emissao automatica ou manual; codigo publico de verificacao; PDF A4 paisagem gerado sem biblioteca externa; revogacao e reemissao auditadas.

Aluno ve criterio faltante em meus-cursos/{slug}/conclusao, lista certificado em meus-cursos/certificados e baixa PDF protegido. Verificacao publica fica em certificado/{code}, com dado minimo e sem download publico.

Modelo HTML e guardado e versionado para renderizacao rica futura. Nesta versao o PDF usa layout simples proprio, sem QR Code grafico e sem assinatura digital.
