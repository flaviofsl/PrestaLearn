<?php
declare(strict_types=1);
namespace Pslms\Api\Domain\Port;
interface WebhookHttpClientInterface {
    /** @param array<string,string> $headers @return int HTTP status */
    public function post(string $url,string $body,array $headers): int;
}
