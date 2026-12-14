# Validação local do PrestaLearn — 2026-12-14

Ambiente: PHP 8.3.32 (binário estático em `~/tools/php-8.3/`) + PHPUnit 11.5.58.
Escopo: tema filho `pslms` + 7 módulos (`pslms_core`, `pslms_identity`,
`pslms_course`, `pslms_enrolment`, `pslms_activities`, `pslms_grade`, `pslms_quiz`).

## Resultado

- `php -l`: 194/194 arquivos PHP sem erro de sintaxe (após correção 1).
- PHPUnit: **25 testes, 61 asserções, OK** (após correção 2).
- Checagem estática: namespaces PSR-4 batem com os caminhos, 15 arquivos YAML
  válidos, toda classe citada em `services.yml` existe, todo template Twig/Smarty
  citado existe, toda tabela `pslms_*` citada é criada por algum instalador.

## Correções feitas nesta validação

1. **Erro de sintaxe** em `pslms_activities/src/Domain/ActivityService.php`:
   aspas simples não escapadas dentro da regex que remove `href="javascript:..."`.
   O módulo nem carregava. Corrigido igual ao padrão já usado no `pslms_core`.
2. **Slug com acento** em `pslms_course/src/Domain/Course.php`: o `iconv`
   TRANSLIT gerava `programac-ao-php-avancada` para "Programação PHP Avançada"
   (ã vira `~a` em algumas plataformas). Adicionado mapa próprio de acentos
   antes do iconv; slug agora é `programacao-php-avancada` em qualquer plataforma.
3. **Extensão de config errada (crítico)**: os 7 módulos usavam
   `config/services.yaml` e `config/routes.yaml`, mas o PrestaShop 9.2 só carrega
   `config/services.yml` (ver `LoadServicesFromModulesPass`) e
   `config/routes.yml` (ver `YamlModuleLoader`). Com `.yaml`, nenhum serviço nem
   rota admin seria registrado — falha silenciosa. Renomeados os 14 arquivos
   para `.yml` e corrigidas as menções nos documentos.

## O que continua pendente

- Instalação em loja PrestaShop 9.2 real (staging): container Symfony, hooks,
  rotas front, checkout e matrícula ponta a ponta ainda não foram exercitados.
- Formulários POST do admin não levam token CSRF; confirmar no staging se o
  kernel admin exige e, se não exigir, adicionar validação própria.
- Push para `flaviofsl/PrestaLearn` continua pendente de permissão de escrita;
  as correções estão commitadas localmente.
