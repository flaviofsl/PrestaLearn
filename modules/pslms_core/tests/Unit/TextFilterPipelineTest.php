<?php
declare(strict_types=1);
namespace Pslms\Core\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Core\Domain\Text\TextFilterPipeline;
final class TextFilterPipelineTest extends TestCase {
    public function testRemovesScriptAndLinksUrl(): void {
        $html = (new TextFilterPipeline())->filter('<p onclick="x()">Oi https://example.com</p><script>alert(1)</script>');
        self::assertStringNotContainsString('script', $html);
        self::assertStringNotContainsString('onclick', $html);
        self::assertStringContainsString('href="https://example.com"', $html);
    }
}
