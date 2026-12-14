<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class GlossaryEntry {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public string $term, public string $definition, public readonly ?int $customerId=null,
        public bool $approved=true, public readonly ?int $id=null,
    ) { if (trim($term)===''||trim($definition)==='') { throw new \InvalidArgumentException('Glossary term and definition are required.'); } }
}
