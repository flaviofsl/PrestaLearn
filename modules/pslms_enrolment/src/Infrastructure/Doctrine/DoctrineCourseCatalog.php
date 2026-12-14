<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Enrolment\Domain\CourseSummary;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
/**
 * Le o contrato de tabelas do pslms_course.
 * Se o modulo de curso ainda nao foi instalado, devolve vazio em vez de quebrar checkout.
 */
final class DoctrineCourseCatalog implements CourseCatalogInterface {
    public function __construct(private readonly Connection $connection) {}
    public function coursesByProduct(int $shopId,int $productId,int $productAttributeId): array {
        if (!$this->tablesExist()) { return []; }
        $rows=$this->connection->fetchAllAssociative(
            'SELECT c.* FROM '._DB_PREFIX_.'pslms_course c INNER JOIN '._DB_PREFIX_.'pslms_course_product cp ON cp.course_id=c.id_pslms_course AND cp.id_shop=c.id_shop WHERE c.id_shop=? AND cp.product_id=? AND (cp.product_attribute_id=? OR cp.product_attribute_id=0)',
            [$shopId,$productId,$productAttributeId]
        );
        return array_map(fn(array $r):CourseSummary=>$this->hydrate($r),$rows);
    }
    public function course(int $shopId,int $courseId): ?CourseSummary {
        if (!$this->tablesExist()) { return null; }
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND id_pslms_course=?',[$shopId,$courseId]);
        return $row===false?null:$this->hydrate($row);
    }
    private function tablesExist(): bool {
        $found=$this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course'");
        $foundProduct=$this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course_product'");
        return $found!==false && $foundProduct!==false;
    }
    private function hydrate(array $r): CourseSummary {
        return new CourseSummary((int)$r['id_shop'],(int)$r['id_pslms_course'],(string)$r['title'],(string)$r['slug'],(bool)$r['visible'],isset($r['access_days'])?(int)$r['access_days']:null);
    }
}
