<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class WikiPage {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public string $title, public string $content='', public int $version=1, public readonly ?int $id=null,
    ) { if (trim($title)==='') { throw new \InvalidArgumentException('Wiki title is required.'); } }
}
