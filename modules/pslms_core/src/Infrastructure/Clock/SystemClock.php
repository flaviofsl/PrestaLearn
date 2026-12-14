<?php
declare(strict_types=1);
namespace Pslms\Core\Infrastructure\Clock;
use Pslms\Core\Domain\Clock\ClockInterface;
final class SystemClock implements ClockInterface {
    public function now(): \DateTimeImmutable { return new \DateTimeImmutable('now'); }
}
