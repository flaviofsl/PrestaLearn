<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\CustomField;
final class CustomFieldValidator {
    public function validate(CustomFieldDefinition $field, mixed $value): void {
        if ($field->required && ($value === null || $value === '')) {
            throw new \InvalidArgumentException(sprintf('Custom field %s is required.', $field->code));
        }
        if ($value === null || $value === '') { return; }
        match ($field->type) {
            'checkbox' => $this->assertBool($field, $value),
            'number' => $this->assertNumber($field, $value),
            'date' => $this->assertDate($field, $value),
            'select' => $this->assertSelect($field, $value),
            default => $this->assertText($field, $value),
        };
    }
    private function assertBool(CustomFieldDefinition $f, mixed $v): void { if (!is_bool($v)) { throw new \InvalidArgumentException($f->code.' must be boolean.'); } }
    private function assertNumber(CustomFieldDefinition $f, mixed $v): void { if (!is_numeric($v)) { throw new \InvalidArgumentException($f->code.' must be numeric.'); } }
    private function assertDate(CustomFieldDefinition $f, mixed $v): void {
        if (!is_string($v) || \DateTimeImmutable::createFromFormat('Y-m-d', $v) === false) { throw new \InvalidArgumentException($f->code.' must be Y-m-d date.'); }
    }
    private function assertSelect(CustomFieldDefinition $f, mixed $v): void { if (!in_array((string) $v, $f->options, true)) { throw new \InvalidArgumentException($f->code.' is outside options.'); } }
    private function assertText(CustomFieldDefinition $f, mixed $v): void { if (!is_string($v)) { throw new \InvalidArgumentException($f->code.' must be text.'); } }
}
