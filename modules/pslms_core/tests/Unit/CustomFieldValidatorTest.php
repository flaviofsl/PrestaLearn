<?php
declare(strict_types=1);
namespace Pslms\Core\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Core\Domain\CustomField\CustomFieldDefinition;
use Pslms\Core\Domain\CustomField\CustomFieldValidator;
final class CustomFieldValidatorTest extends TestCase {
    public function testRequiredAndSelect(): void {
        $validator = new CustomFieldValidator();
        $field = new CustomFieldDefinition('course', 'level', 'select', 'Level', true, ['basic','advanced']);
        $validator->validate($field, 'basic');
        $this->expectException(\InvalidArgumentException::class);
        $validator->validate($field, 'expert');
    }
}
