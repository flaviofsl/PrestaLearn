<?php
declare(strict_types=1);
namespace Pslms\Course\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Course\Domain\Course;
final class CourseTest extends TestCase {
    public function testSlugifyAndValidation(): void {
        $course=new Course(1,'PHP-01','','Programação PHP Avançada');
        self::assertSame('programacao-php-avancada',$course->slug);
        $this->expectException(\InvalidArgumentException::class);
        new Course(1,'X','x','Title','','invalid-format');
    }
}
