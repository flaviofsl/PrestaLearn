# Implementação P0 — tema filho + pslms_core

Base: PrestaShop 9.2.2 baixado em `../sources/prestashop-9.2` e Hummingbird 2.1.3 baixado em `../sources/hummingbird` para conferir templates e blocos reais.

Conteúdo desta entrega:
- `themes/pslms/` tema filho do Hummingbird.
- `modules/pslms_core/` módulo Symfony com domínio puro, Doctrine, disponibilidade, campos customizados, pipeline de texto, auditoria, outbox e permissões base.
- `modules/pslms_identity/` perfil de aprendizagem, papéis por curso, identidade externa preparada, admin Symfony e página de perfil.
- `modules/pslms_enrolment/` matrícula por pedido pago, manual, coorte, meta e autoinscrição, Meus cursos, admin Symfony e comando de expiração. Lê curso pelo contrato de tabelas do futuro `pslms_course`.

Como instalar em uma loja PrestaShop 9.2 de staging:
1. Instalar e ativar o Hummingbird 2.1.
2. Copiar `themes/pslms` para `themes/pslms` da loja e ativar o tema PSLMS.
3. Copiar `modules/pslms_core`, `modules/pslms_identity` e `modules/pslms_enrolment` para `modules/` da loja.
4. No backoffice, instalar PSLMS Core, depois PSLMS Identity e depois PSLMS Enrolment. A instalação cria as tabelas `ps_pslms_*` usando o prefixo da loja.
5. Conferir produto comum, Minha conta logado e visitante, admin de perfis e papéis e a página meus-cursos/perfil.

Decisões conferidas no código real:
- Hummingbird já tem hook `displayProductAdditionalInfo` em `templates/catalog/_partials/product-additional-info.tpl`, então o tema filho não sobrescreve `product.tpl`. O widget de curso do `pslms_course` vai usar esse hook.
- Hummingbird já tem bloco `display_customer_account` em `templates/customer/my-account.tpl`, então o tema filho só acrescenta o link Meus cursos nesse bloco, com `extends file='parent:customer/my-account.tpl'`.
- CSS e JS de tema filho só carregam automaticamente se chamarem `assets/css/custom.css` e `assets/js/custom.js`, conforme `classes/controller/FrontController.php` do PrestaShop 9.2. Por isso não usamos `pslms.css`.

Validação local em 2026-12-14 (PHP 8.3.32 + PHPUnit 11): `php -l` limpo nos 194 arquivos PHP e 25 testes unitários passando; detalhes e correções em `docs/validacao-local-2026-12-14.md` do repositório. Atenção: o PrestaShop 9.2 só carrega `config/services.yml` e `config/routes.yml` de módulo (não `.yaml`). A instalação em loja real (staging) continua obrigatória antes de considerar qualquer módulo concluído.
