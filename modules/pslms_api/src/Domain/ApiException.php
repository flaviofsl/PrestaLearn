<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
final class ApiException extends \DomainException {
    public function __construct(public readonly string $errorCode,string $message,public readonly int $status=400) {
        parent::__construct($message);
    }
}
