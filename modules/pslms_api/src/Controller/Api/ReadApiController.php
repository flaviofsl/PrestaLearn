<?php
declare(strict_types=1);
namespace Pslms\Api\Controller\Api;
use Pslms\Api\Domain\ApiException;
use Pslms\Api\Domain\ApiReadService;
use Pslms\Api\Domain\ApiTokenService;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
final class ReadApiController {
    public function __construct(
        private readonly ApiTokenService $tokenService,
        private readonly ApiReadService $readService,
        private readonly ApiRepositoryInterface $repository,
    ) {}
    public function courses(Request $request): JsonResponse { return $this->handle($request,'courses:read',fn($t)=>$this->readService->courses($t,(int)$request->query->get('page',1),(int)$request->query->get('per_page',20))); }
    public function course(int $id,Request $request): JsonResponse { return $this->handle($request,'courses:read',fn($t)=>$this->readService->course($t,$id)); }
    public function courseActivities(int $id,Request $request): JsonResponse { return $this->handle($request,'courses:read',fn($t)=>$this->readService->courseActivities($t,$id)); }
    public function courseEnrolments(int $id,Request $request): JsonResponse { return $this->handle($request,'enrolments:read',fn($t)=>$this->readService->enrolments($t,$id,null,(int)$request->query->get('page',1),(int)$request->query->get('per_page',20))); }
    public function courseMediaProgress(int $id,Request $request): JsonResponse { return $this->handle($request,'media:read',fn($t)=>$this->readService->courseMediaProgress($t,$id)); }
    public function student(int $customerId,Request $request): JsonResponse { return $this->handle($request,'students:read',fn($t)=>$this->readService->student($t,$customerId)); }
    public function studentEnrolments(int $customerId,Request $request): JsonResponse { return $this->handle($request,'enrolments:read',fn($t)=>$this->readService->enrolments($t,null,$customerId,(int)$request->query->get('page',1),(int)$request->query->get('per_page',20))); }
    public function studentProgress(int $customerId,Request $request): JsonResponse { return $this->handle($request,'progress:read',fn($t)=>$this->readService->studentProgress($t,$customerId)); }
    public function studentGrades(int $customerId,Request $request): JsonResponse { return $this->handle($request,'grades:read',fn($t)=>$this->readService->studentGrades($t,$customerId)); }
    public function summary(Request $request): JsonResponse { return $this->handle($request,'reports:read',fn($t)=>$this->readService->summary($t)); }
    public function studentCertificates(int $customerId,Request $request): JsonResponse { return $this->handle($request,'certificates:read',fn($t)=>$this->readService->studentCertificates($t,$customerId)); }
    private function handle(Request $request,string $scope,callable $callback): JsonResponse {
        $started=microtime(true); $token=null; $status=200;
        try {
            $token=$this->tokenService->authenticate($request->headers->get('Authorization'),$scope,(string)$request->getClientIp());
            $payload=$callback($token);
            return new JsonResponse($payload,200);
        } catch (ApiException $e) {
            $status=$e->status;
            return new JsonResponse(['error'=>['code'=>$e->errorCode,'message'=>$e->getMessage()]],$status);
        } catch (\Throwable) {
            $status=500;
            return new JsonResponse(['error'=>['code'=>'internal_error','message'=>'Internal error.']],500);
        } finally {
            try {
                $this->repository->logRequest($token?->shopId??0,$token?->id,$request->getMethod(),$request->getPathInfo(),$status,(int)round((microtime(true)-$started)*1000));
            } catch (\Throwable) {
            }
        }
    }
}
