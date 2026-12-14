<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Clock;
interface ClockInterface { public function now(): \DateTimeImmutable; }
