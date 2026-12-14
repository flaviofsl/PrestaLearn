<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
use Pslms\Course\Domain\Port\AuditLoggerInterface;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
use Pslms\Course\Domain\Port\EnrolmentCheckerInterface;
use Pslms\Course\Domain\Port\ProductReaderInterface;
final class CourseService {
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly ProductReaderInterface $products,
        private readonly EnrolmentCheckerInterface $enrolments,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function create(Course $course,?int $actorId): Course {
        $id=$this->courses->save($course);
        $saved=$this->withId($course,$id);
        $this->audit->log($course->shopId,'employee',$actorId,'course.created','course',$id,['code'=>$course->code,'slug'=>$course->slug]);
        return $saved;
    }
    public function update(Course $course,?int $actorId): Course {
        if ($course->id===null) { throw new \DomainException('Course id is required to update.'); }
        $existing=$this->courses->find($course->shopId,$course->id);
        if ($existing===null) { throw new \DomainException('Course not found.'); }
        if ($existing->format!==$course->format && $this->enrolments->hasAnyEnrolment($course->shopId,$course->id)) {
            throw new \DomainException('Course format cannot change after enrolments exist.');
        }
        $this->courses->save($course);
        $this->audit->log($course->shopId,'employee',$actorId,'course.updated','course',$course->id);
        return $course;
    }
    public function archive(int $shopId,int $courseId,?int $actorId): void {
        $course=$this->courses->find($shopId,$courseId);
        if ($course===null) { throw new \DomainException('Course not found.'); }
        $course->archive();
        $this->courses->save($course);
        $this->audit->log($shopId,'employee',$actorId,'course.archived','course',$courseId);
    }
    public function linkProduct(int $shopId,int $courseId,int $productId,int $productAttributeId,?int $actorId): void {
        if ($this->courses->find($shopId,$courseId)===null) { throw new \DomainException('Course not found.'); }
        $isVirtual=$this->products->isVirtualProduct($shopId,$productId);
        if ($isVirtual===null) { throw new \DomainException('Product not found.'); }
        if (!$isVirtual) { throw new \DomainException('Course product must be virtual or have digital delivery.'); }
        $this->courses->linkProduct($shopId,$courseId,$productId,$productAttributeId);
        $this->audit->log($shopId,'employee',$actorId,'course.product_linked','course',$courseId,['product_id'=>$productId,'product_attribute_id'=>$productAttributeId]);
    }
    private function withId(Course $c,int $id): Course {
        return new Course($c->shopId,$c->code,$c->slug,$c->title,$c->summary,$c->format,$c->visible,$c->startAt,$c->endAt,$c->workloadMinutes,$c->accessDays,$id);
    }
}
