<?php
declare(strict_types=1);
namespace Pslms\Ai\Domain\Port;
interface AiProviderInterface {
    public function isConfigured(): bool;
    public function providerName(): string;
    public function complete(string $systemPrompt,string $userPrompt): string;
}
