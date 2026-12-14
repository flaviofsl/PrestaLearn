# pslms_repository

Repositorio de arquivos LMS para PrestaShop 9.2 / Symfony 6.4: upload validado, armazenamento fora da raiz publica em var/pslms_files, download protegido por matricula, papel ou dono, pacote SCORM/H5P com descompactacao segura e launch resolvido do manifesto.

Arquivo de aluno nasce com scan_status pending. Sem scanner configurado, nao fingimos varredura: entrega fica visivel para dono, professor e gestor, e arquivo infected nunca baixa. Antivirus entra como porta quando houver ClamAV ou servico equivalente na loja.

Activities aceita file_id em resource e folder, arquivo enviado em assign e package_id em scorm, imscp e h5pactivity. Repositorio externo tipo Drive e CDN ficam fora desta versao.
