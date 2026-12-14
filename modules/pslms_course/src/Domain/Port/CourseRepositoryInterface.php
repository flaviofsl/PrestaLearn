<?php
declare(strict_types=1);
namespace Pslms\Course\Domain\Port;
interface CourseRepositoryInterface {
    public function save(\Pslms\Course\Domain\Course $course): int;
    public function find(int $shopId,int $courseId): ?\Pslms\Course\Domain\Course;
    public function findBySlug(int $shopId,string $slug): ?\Pslms\Course\Domain\Course;
    /** @return \Pslms\Course\Domain\Course[] */ public function listByShop(int $shopId,int $limit=200): array;
    /** @return \Pslms\Course\Domain\Course[] */ public function coursesByProduct(int $shopId,int $productId,int $productAttributeId): array;
    public function linkProduct(int $shopId,int $courseId,int $productId,int $productAttributeId): void;
    public function unlinkProduct(int $shopId,int $courseId,int $productId,int $productAttributeId): void;
    public function saveSection(\Pslms\Course\Domain\CourseSection $section): int;
    /** @return \Pslms\Course\Domain\CourseSection[] */ public function sections(int $shopId,int $courseId): array;
    public function saveCategory(\Pslms\Course\Domain\CourseCategory $category): int;
    /** @return \Pslms\Course\Domain\CourseCategory[] */ public function categories(int $shopId): array;
    public function linkCategory(int $shopId,int $courseId,int $categoryId): void;
}
