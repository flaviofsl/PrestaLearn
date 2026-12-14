<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
/** Espelha alunos ativos de um curso origem para um curso destino. */
final class MetaEnrolHandler {
    public function __construct(
        private readonly EnrolmentRepositoryInterface $repository,
        private readonly CourseCatalogInterface $catalog,
        private readonly EnrolmentService $enrolments,
    ) {}
    public function __invoke(int $shopId,int $sourceCourseId,int $targetCourseId,?int $actorId): int {
        $target=$this->catalog->course($shopId,$targetCourseId);
        if ($target===null) { throw new \DomainException('Target course not found.'); }
        $count=0; $now=new \DateTimeImmutable('now');
        foreach ($this->repository->listByShop($shopId,1000) as $enrolment) {
            if ($enrolment->courseId!==$sourceCourseId || !$enrolment->isActiveAt($now)) { continue; }
            $this->enrolments->enrol($shopId,$targetCourseId,$enrolment->customerId,'meta','course',(string)$sourceCourseId,$target->accessDays,null,null,null,'employee',$actorId);
            $count++;
        }
        return $count;
    }
}
