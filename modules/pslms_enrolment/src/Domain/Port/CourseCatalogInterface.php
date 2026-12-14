<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain\Port;
interface CourseCatalogInterface {
    /** @return \Pslms\Enrolment\Domain\CourseSummary[] */
    public function coursesByProduct(int $shopId,int $productId,int $productAttributeId): array;
    public function course(int $shopId,int $courseId): ?\Pslms\Enrolment\Domain\CourseSummary;
}
