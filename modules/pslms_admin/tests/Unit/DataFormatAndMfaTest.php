<?php
declare(strict_types=1);
namespace Pslms\Admin\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Admin\Domain\DataFormatExporter;
use Pslms\Admin\Domain\PolicyMfaService;
final class DataFormatAndMfaTest extends TestCase {
    public function testExportFormats(): void {
        $e=new DataFormatExporter(); $rows=[['name'=>'Ana','grade'=>90]];
        self::assertStringContainsString('Ana',$e->export($rows,'csv'));
        self::assertStringContainsString('"grade": 90',$e->export($rows,'json'));
        self::assertStringContainsString('<td>Ana</td>',$e->export($rows,'html','Notas'));
        self::assertStringStartsWith('%PDF-1.4',$e->export($rows,'pdf','Notas'));
        $this->expectException(\InvalidArgumentException::class);
        $e->export($rows,'docx');
    }
    public function testTotpRoundTrip(): void {
        $m=(new \ReflectionClass(PolicyMfaService::class))->newInstanceWithoutConstructor();
        $secret=$m->generateTotpSecret(); $timestamp=1700000000;
        self::assertTrue($m->verifyTotp($secret,$m->totp($secret,$timestamp),$timestamp));
        self::assertFalse($m->verifyTotp($secret,'000000',$timestamp));
    }
}
