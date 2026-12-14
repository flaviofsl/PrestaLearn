<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
final class CourseCategory {
    public string $slug;
    public function __construct(
        public readonly int $shopId,
        public string $title,
        string $slug='',
        public readonly int $parentId=0,
        public int $position=0,
        public bool $visible=true,
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||trim($title)==='') { throw new \InvalidArgumentException('Invalid course category.'); }
        $this->slug=Course::slugify($slug!==''?$slug:$title);
    }
}
