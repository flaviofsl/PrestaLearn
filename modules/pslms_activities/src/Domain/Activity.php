<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class Activity {
    /** @param array<string,mixed> $content */
    public function __construct(
        public readonly int $shopId,
        public readonly int $courseId,
        public readonly int $sectionId,
        public readonly string $type,
        public string $title,
        public string $summary='',
        public array $content=[],
        public int $position=0,
        public bool $visible=true,
        public string $completionMode='view',
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||$courseId<=0||$sectionId<0||trim($title)==='') { throw new \InvalidArgumentException('Invalid activity.'); }
        if (!in_array($completionMode,['none','view','manual'],true)) { throw new \InvalidArgumentException('Invalid completion mode.'); }
    }
}
