<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\Port\CohortRepositoryInterface;
final class CohortEnrolHandler {
    public function __construct(private readonly CohortRepositoryInterface $cohorts, private readonly EnrolmentService $enrolments) {}
    /** @return int quantidade de matriculas processadas */
    public function __invoke(int $shopId,int $cohortId,?int $actorId): int {
        $count=0;
        foreach ($this->cohorts->courses($shopId,$cohortId) as $course) {
            foreach ($this->cohorts->memberCustomerIds($shopId,$cohortId) as $customerId) {
                $this->enrolments->enrol($shopId,$course['courseId'],$customerId,'cohort','cohort',(string)$cohortId,$course['accessDays'],null,null,null,'employee',$actorId);
                $count++;
            }
        }
        return $count;
    }
}
