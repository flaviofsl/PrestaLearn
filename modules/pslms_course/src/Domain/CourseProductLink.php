<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
final class CourseProductLink {
    public function __construct(
        public readonly int $shopId,
        public readonly int $courseId,
        public readonly int $productId,
        public readonly int $productAttributeId=0,
        public readonly int $position=0,
    ) {
        if ($shopId<=0||$courseId<=0||$productId<=0||$productAttributeId<0) {
            throw new \InvalidArgumentException('Invalid course product link.');
        }
    }
}
