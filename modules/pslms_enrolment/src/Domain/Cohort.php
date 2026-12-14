<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
final class Cohort {
    public function __construct(
        public readonly int $shopId,
        public readonly string $code,
        public readonly string $title,
        public readonly bool $visible=true,
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||trim($code)===''||trim($title)==='') { throw new \InvalidArgumentException('Invalid cohort.'); }
    }
}
