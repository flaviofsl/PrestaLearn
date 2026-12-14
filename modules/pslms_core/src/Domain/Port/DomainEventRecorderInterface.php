<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Port;
use Pslms\Core\Domain\Event\OutboxEvent;
interface DomainEventRecorderInterface { public function record(OutboxEvent $event): void; }
