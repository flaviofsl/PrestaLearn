<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
use Doctrine\DBAL\Connection;
/** Matricula externa: categoria, flatfile CSV, guest somente leitura, IMS/LDAP/LTI por fato confiavel. */
final class ExternalEnrolmentService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function enrol(int $shopId,int $courseId,int $customerId,string $method,string $sourceId): bool {
        if (!in_array($method,['category','database','flatfile','guest','imsenterprise','ldap','lti'],true)) {
            throw new \InvalidArgumentException('Unsupported external enrolment method.');
        }
        $now=gmdate('Y-m-d H:i:s');
        return $this->connection->executeStatement(
            "INSERT IGNORE INTO `{$this->prefix}pslms_enrolment` (id_shop,course_id,customer_id,method,status,source_type,source_id,starts_at,created_at,updated_at) VALUES (:shop,:course,:customer,:method,'active',:method,:source,:now,:now,:now)",
            ['shop'=>$shopId,'course'=>$courseId,'customer'=>$customerId,'method'=>$method,'source'=>$sourceId,'now'=>$now]
        )>0;
    }
    /** Flatfile: customer_id,course_id por linha, com cabecalho opcional. */
    public function importFlatfile(int $shopId,string $content): int {
        $count=0;
        foreach (preg_split('/\r?\n/',$content)?:[] as $line) {
            $line=trim($line);
            if ($line===''||str_starts_with($line,'customer_id')) { continue; }
            [$customerId,$courseId]=array_pad(array_map('trim',str_getcsv($line)),2,'0');
            if ((int)$customerId>0&&(int)$courseId>0&&$this->enrol($shopId,(int)$courseId,(int)$customerId,'flatfile','flatfile-'.$courseId.'-'.$customerId)) { $count++; }
        }
        return $count;
    }
    /** Categoria: matricula em todo curso visivel da categoria. */
    public function enrolCategory(int $shopId,int $categoryId,int $customerId): int {
        $courses=$this->connection->fetchFirstColumn(
            "SELECT c.id_pslms_course FROM `{$this->prefix}pslms_course` c JOIN `{$this->prefix}pslms_course_category_link` l ON l.id_shop=c.id_shop AND l.course_id=c.id_pslms_course AND l.category_id=:category WHERE c.id_shop=:shop AND c.visible=1",
            ['shop'=>$shopId,'category'=>$categoryId]
        );
        $count=0;
        foreach ($courses as $courseId) {
            if ($this->enrol($shopId,(int)$courseId,$customerId,'category','category-'.$categoryId)) { $count++; }
        }
        return $count;
    }
}
