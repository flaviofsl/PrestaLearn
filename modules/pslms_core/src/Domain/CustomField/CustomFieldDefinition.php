<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\CustomField;
final class CustomFieldDefinition {
    public const TYPES = ['checkbox','date','number','select','text','textarea'];
    /** @param string[] $options */
    public function __construct(
        public readonly string $entityType,
        public readonly string $code,
        public readonly string $type,
        public readonly string $label,
        public readonly bool $required = false,
        public readonly array $options = [],
    ) {
        if (!in_array($type, self::TYPES, true)) { throw new \InvalidArgumentException('Unsupported custom field type.'); }
        if ($type === 'select' && $options === []) { throw new \InvalidArgumentException('Select custom field needs options.'); }
    }
}
