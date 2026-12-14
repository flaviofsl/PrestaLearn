<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Port;
use Pslms\Core\Domain\Audit\AuditEntry;
interface AuditLoggerInterface { public function log(AuditEntry $entry): void; }
