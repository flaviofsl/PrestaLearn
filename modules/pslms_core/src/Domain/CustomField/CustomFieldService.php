<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\CustomField;
use Doctrine\DBAL\Connection;
/** Campo customizado e campo de perfil: definicao, valor validado e leitura por entidade. */
final class CustomFieldService {
    private readonly string $prefix;
    public function __construct(
        private readonly Connection $connection,
        private readonly CustomFieldValidator $validator,
    ) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function define(int $shopId,CustomFieldDefinition $field): int {
        $this->connection->executeStatement(
            "INSERT INTO `{$this->prefix}pslms_custom_field` (id_shop,entity_type,code,type,label,required,options_json)
             VALUES (:shop,:entity,:code,:type,:label,:required,:options)
             ON DUPLICATE KEY UPDATE type=VALUES(type), label=VALUES(label), required=VALUES(required), options_json=VALUES(options_json)",
            ['shop'=>$shopId,'entity'=>$field->entityType,'code'=>$field->code,'type'=>$field->type,'label'=>$field->label,
             'required'=>$field->required?1:0,'options'=>json_encode($field->options,JSON_THROW_ON_ERROR)]
        );
        $id=$this->connection->fetchOne("SELECT id_pslms_custom_field FROM `{$this->prefix}pslms_custom_field` WHERE id_shop=:shop AND entity_type=:entity AND code=:code",
            ['shop'=>$shopId,'entity'=>$field->entityType,'code'=>$field->code]);
        return (int)$id;
    }
    public function definitions(int $shopId,string $entityType): array {
        return $this->connection->fetchAllAssociative(
            "SELECT * FROM `{$this->prefix}pslms_custom_field` WHERE id_shop=:shop AND entity_type=:entity ORDER BY position,label",
            ['shop'=>$shopId,'entity'=>$entityType]
        );
    }
    public function setValue(int $shopId,string $entityType,int $entityId,string $code,mixed $value): void {
        $row=$this->connection->fetchAssociative(
            "SELECT * FROM `{$this->prefix}pslms_custom_field` WHERE id_shop=:shop AND entity_type=:entity AND code=:code",
            ['shop'=>$shopId,'entity'=>$entityType,'code'=>$code]
        );
        if (!$row) { throw new \DomainException('Custom field not defined.'); }
        $field=new CustomFieldDefinition($entityType,$code,(string)$row['type'],(string)$row['label'],(bool)$row['required'],
            json_decode((string)($row['options_json']??'[]'),true)?:[]);
        $this->validator->validate($field,$value);
        $this->connection->executeStatement(
            "DELETE FROM `{$this->prefix}pslms_custom_field_value` WHERE id_shop=:shop AND field_id=:field AND entity_id=:entity",
            ['shop'=>$shopId,'field'=>(int)$row['id_pslms_custom_field'],'entity'=>$entityId]
        );
        $this->connection->insert($this->prefix.'pslms_custom_field_value',[
            'id_shop'=>$shopId,'field_id'=>(int)$row['id_pslms_custom_field'],'entity_id'=>$entityId,
            'value_text'=>is_bool($value)?($value?'1':'0'):(is_numeric($value)?null:(string)$value),
            'value_number'=>is_numeric($value)?(float)$value:null,
            'value_date'=>$field->type==='date'?(string)$value:null,
        ]);
    }
    public function values(int $shopId,string $entityType,int $entityId): array {
        $rows=$this->connection->fetchAllAssociative(
            "SELECT f.code,f.type,v.value_text,v.value_number,v.value_date FROM `{$this->prefix}pslms_custom_field` f
             LEFT JOIN `{$this->prefix}pslms_custom_field_value` v ON v.id_shop=f.id_shop AND v.field_id=f.id_pslms_custom_field AND v.entity_id=:entity
             WHERE f.id_shop=:shop AND f.entity_type=:entityType ORDER BY f.position,f.label",
            ['shop'=>$shopId,'entity'=>$entityId,'entityType'=>$entityType]
        );
        $values=[];
        foreach ($rows as $row) {
            $values[$row['code']]=$row['value_number']??$row['value_date']??$row['value_text'];
        }
        return $values;
    }
    /** Campo de perfil usa entity_type=profile, incluindo menu/social como select/text. */
    public function profileValues(int $shopId,int $customerId): array {
        return $this->values($shopId,'profile',$customerId);
    }
}
