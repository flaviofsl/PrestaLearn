<?php
declare(strict_types=1);
namespace Pslms\Ai\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Ai\Domain\AiAssistantService;
use Pslms\Ai\Domain\Port\AiProviderInterface;
final class AiAssistantServiceTest extends TestCase {
    public function testAssistantUsesProvider(): void {
        $provider=new class implements AiProviderInterface {
            public function isConfigured(): bool { return true; }
            public function providerName(): string { return 'fake'; }
            public function complete(string $s,string $u): string { return 'resumo'; }
        };
        self::assertSame('resumo',(new AiAssistantService($provider))->summarizeCourse('PHP','conteudo'));
    }
}
