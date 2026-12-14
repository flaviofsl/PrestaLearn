# pslms_course — AI Context

> Leia antes de mexer neste modulo. Padrao geral: `.ai/CONTEXT.md` da raiz e `docs/auditoria-modulos-regras-ai-prestashop.md`.

## Responsabilidade

Curso, secao, categoria, formato, pre-requisito e vinculo curso-produto.

## Regras

- Sem retrocompatibilidade com Moodle, Classic, PrestaShop 8, ObjectModel, override ou API legada.
- Dominio em PHP puro, classe `final`, `declare(strict_types=1)`, tipagem completa.
- Servico e rota em YAML: `config/services.yml` e `config/routes.yml`.
- Toda entidade LMS e escopada por loja com `id_shop` quando aplicavel.
- Integracao com outro modulo por contrato de tabela e outbox do `pslms_core`, sem acoplamento direto de classe.
- Segredo so por variavel de ambiente, nunca em tabela, log ou resposta de API.
- Comportamento novo pede teste; staging real continua pendente, nao declarar validado sem loja real.

## Servicos registrados

- `Pslms\Course\Domain\Port\CourseRepositoryInterface`
- `Pslms\Course\Domain\Port\ProductReaderInterface`
- `Pslms\Course\Domain\Port\EnrolmentCheckerInterface`
- `Pslms\Course\Domain\Port\AuditLoggerInterface`
- `Pslms\Course\Domain\CourseService`
- `Pslms\Course\Application\CreateCourseHandler`
- `Pslms\Course\Application\UpdateCourseHandler`
- `Pslms\Course\Application\LinkCourseToProductHandler`
- `Pslms\Course\Infrastructure\Doctrine\DoctrineCourseRepository`
- `Pslms\Course\Infrastructure\Doctrine\DoctrineProductReader`
- `Pslms\Course\Infrastructure\Doctrine\DoctrineEnrolmentChecker`
- `Pslms\Course\Infrastructure\Doctrine\DoctrineAuditLogger`
- `Pslms\Course\Controller\Admin\CourseAdminController`

## Rotas

- `/pslms/courses`
- `/pslms/courses`
- `/pslms/courses/{id}`
- `/pslms/courses/{id}/archive`
- `/pslms/courses/{id}/products`
- `/pslms/courses/{id}/products/unlink`
- `/pslms/courses/{id}/sections`
- `/pslms/course-categories`

## Tabelas e contratos citados no codigo

- `pslms_audit_log`
- `pslms_core`
- `pslms_course`
- `pslms_course_admin_index`
- `pslms_course_category`
- `pslms_course_category_link`
- `pslms_course_page`
- `pslms_course_prerequisite`
- `pslms_course_product`
- `pslms_course_section`
- `pslms_enrolment`
- `pslms_identity`
- `pslms_identity_role`
- `pslms_outbox_event`

## Testes

- `CourseServiceTest.php`
- `CourseTest.php`
