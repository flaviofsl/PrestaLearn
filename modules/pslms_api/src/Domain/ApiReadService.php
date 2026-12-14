<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
final class ApiReadService {
    public function __construct(private readonly ApiRepositoryInterface $repository) {}
    public function pagination(int $page,int $perPage): array {
        return [max(1,$page),max(1,min(100,$perPage))];
    }
    /** @return array{data:array,meta:array} */
    public function courses(ApiToken $token,int $page,int $perPage): array {
        [$page,$perPage]=$this->pagination($page,$perPage);
        return ['data'=>$this->repository->courses($token->shopId,$page,$perPage),'meta'=>['page'=>$page,'per_page'=>$perPage,'total'=>$this->repository->coursesTotal($token->shopId)]];
    }
    public function course(ApiToken $token,int $courseId): array {
        $course=$this->repository->course($token->shopId,$courseId);
        if ($course===null) { throw new ApiException('not_found','Course not found.',404); }
        return ['data'=>$course];
    }
    public function courseActivities(ApiToken $token,int $courseId): array { return ['data'=>$this->repository->courseActivities($token->shopId,$courseId)]; }
    public function student(ApiToken $token,int $customerId): array {
        $student=$this->repository->student($token->shopId,$customerId);
        if ($student===null) { throw new ApiException('not_found','Student not found.',404); }
        return ['data'=>$student];
    }
    public function enrolments(ApiToken $token,?int $courseId,?int $customerId,int $page,int $perPage): array {
        [$page,$perPage]=$this->pagination($page,$perPage);
        return ['data'=>$this->repository->enrolments($token->shopId,$courseId,$customerId,$page,$perPage),'meta'=>['page'=>$page,'per_page'=>$perPage]];
    }
    public function studentProgress(ApiToken $token,int $customerId): array { return ['data'=>$this->repository->studentProgress($token->shopId,$customerId)]; }
    public function studentGrades(ApiToken $token,int $customerId): array { return ['data'=>$this->repository->studentGrades($token->shopId,$customerId)]; }
    public function courseMediaProgress(ApiToken $token,int $courseId): array { return ['data'=>$this->repository->courseMediaProgress($token->shopId,$courseId)]; }
    public function summary(ApiToken $token): array { return ['data'=>$this->repository->summary($token->shopId)]; }
    public function studentCertificates(ApiToken $token,int $customerId): array { return ['data'=>$this->repository->studentCertificates($token->shopId,$customerId)]; }
}
