<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
use Doctrine\DBAL\Connection;
/** Content bank: item H5P reutilizavel, versao, busca e vinculo com curso/atividade. */
final class ContentBankService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function create(int $shopId,?int $courseId,string $title,string $contentType,?int $packageId,array $metadata=[]): int {
        $this->ensureTable();
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_content_bank_item',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'title'=>$title,'content_type'=>$contentType,
            'package_id'=>$packageId,'metadata_json'=>json_encode($metadata,JSON_THROW_ON_ERROR),
            'version'=>1,'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function newVersion(int $shopId,int $itemId,?int $packageId,array $metadata=[]): int {
        $this->ensureTable();
        $item=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_content_bank_item` WHERE id_shop=:shop AND id_pslms_content_bank_item=:id",['shop'=>$shopId,'id'=>$itemId]);
        if (!$item) { throw new \DomainException('Content bank item not found.'); }
        return $this->create($shopId,$item['course_id']!==null?(int)$item['course_id']:null,(string)$item['title'],(string)$item['content_type'],$packageId,$metadata);
    }
    public function search(int $shopId,string $query='',?int $courseId=null): array {
        $this->ensureTable();
        $sql="SELECT * FROM `{$this->prefix}pslms_content_bank_item` WHERE id_shop=:shop";
        $params=['shop'=>$shopId];
        if ($courseId!==null) { $sql.=' AND course_id=:course'; $params['course']=$courseId; }
        if (trim($query)!=='') { $sql.=' AND title LIKE :query'; $params['query']='%'.trim($query).'%'; }
        return $this->connection->fetchAllAssociative($sql.' ORDER BY updated_at DESC LIMIT 100',$params);
    }
    /** Metadados H5P a partir de h5p.json do pacote extraido. */
    public function h5pMetadata(string $h5pJson): array {
        $data=json_decode($h5pJson,true);
        if (!is_array($data)) { throw new \InvalidArgumentException('Invalid h5p.json.'); }
        return [
            'title'=>(string)($data['title']??'H5P content'),
            'main_library'=>(string)($data['mainLibrary']??''),
            'embed_types'=>$data['embedTypes']??[],
            'preloaded_dependencies'=>$data['preloadedDependencies']??[],
        ];
    }
    private function ensureTable(): void {
        $this->connection->executeStatement("CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_content_bank_item` (`id_pslms_content_bank_item` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NULL, `title` VARCHAR(255) NOT NULL, `content_type` VARCHAR(64) NOT NULL, `package_id` INT UNSIGNED NULL, `metadata_json` LONGTEXT NULL, `version` INT UNSIGNED NOT NULL DEFAULT 1, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_content_bank_item`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
}
