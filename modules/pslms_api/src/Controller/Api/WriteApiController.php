<?php
declare(strict_types=1);
namespace Pslms\Api\Controller\Api;
use Pslms\Api\Domain\ApiException;
use Pslms\Api\Domain\ApiTokenService;
use Pslms\Api\Domain\ApiWriteService;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
final class WriteApiController {
    public function __construct(
        private readonly ApiTokenService $tokenService,
        private readonly ApiWriteService $writeService,
        private readonly ApiRepositoryInterface $repository,
    ) {}
    public function createEnrolment(Request $request): JsonResponse {
        return $this->handle($request,'enrolments:write',fn($token,$body,$key)=>$this->writeService->createEnrolment($token,$body,$key));
    }
    public function suspendEnrolment(int $id,Request $request): JsonResponse {
        return $this->handle($request,'enrolments:write',fn($token)=>$this->writeService->suspendEnrolment($token,$id));
    }
    public function cancelEnrolment(int $id,Request $request): JsonResponse {
        return $this->handle($request,'enrolments:write',fn($token)=>$this->writeService->cancelEnrolment($token,$id));
    }
    public function queueNotification(Request $request): JsonResponse {
        return $this->handle($request,'notifications:write',fn($token,$body,$key)=>$this->writeService->queueNotification($token,$body,$key));
    }
    public function grantRole(int $customerId,Request $request): JsonResponse {
        return $this->handle($request,'roles:write',fn($token,$body)=>$this->writeService->grantRole($token,$customerId,$body));
    }
    private function handle(Request $request,string $scope,callable $operation): JsonResponse {
        $started=microtime(true); $token=null; $status=200;
        try {
            $token=$this->tokenService->authenticate($request->headers->get('Authorization'),$scope,(string)$request->getClientIp());
            $rawBody=(string)$request->getContent();
            $body=json_decode($rawBody!==''?$rawBody:'{}',true);
            if (!is_array($body)) { throw new ApiException('validation_error','JSON body must be an object.',422); }
            $key=$request->headers->get('Idempotency-Key');
            $result=$this->writeService->idempotent($token,$key,$rawBody,fn()=> $operation($token,$body,(string)$key));
            $status=$result['status'];
            return new JsonResponse($result['payload'],$status);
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
