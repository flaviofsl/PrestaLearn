<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
final class ApiWriteService {
    public function __construct(
        private readonly ApiRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /**
     * Executa escrita uma unica vez por token e Idempotency-Key.
     * Mesma chave e mesmo corpo devolve a resposta gravada. Mesma chave e corpo diferente conflita.
     * @return array{status:int,payload:array}
     */
    public function idempotent(ApiToken $token,?string $key,string $rawBody,callable $operation): array {
        if ($key===null||trim($key)==='') {
            throw new ApiException('idempotency_key_required','Idempotency-Key header is required for writes.',422);
        }
        if ($token->id===null) { throw new ApiException('unauthorized','Invalid token.',401); }
        $bodyHash=hash('sha256',$rawBody);
        $existing=$this->repository->findIdempotency($token->id,trim($key));
        if ($existing!==null) {
            if (!hash_equals($existing['body_hash'],$bodyHash)) {
                throw new ApiException('idempotency_conflict','Idempotency-Key was already used with a different body.',409);
            }
            return ['status'=>$existing['status'],'payload'=>$existing['response']];
        }
        $result=$operation();
        $status=(int)($result['status']??200);
        $payload=is_array($result['payload']??null)?$result['payload']:[];
        $this->repository->saveIdempotency($token->shopId,$token->id,trim($key),$bodyHash,$status,$payload);
        return ['status'=>$status,'payload'=>$payload];
    }
    public function createEnrolment(ApiToken $token,array $body,string $idempotencyKey): array {
        $courseId=(int)($body['course_id']??0);
        $customerId=(int)($body['customer_id']??0);
        if ($courseId<=0||$customerId<=0) { throw new ApiException('validation_error','course_id and customer_id are required.',422); }
        $enrolment=$this->repository->createEnrolment($token->shopId,$courseId,$customerId,$this->date($body['starts_at']??null),$this->date($body['ends_at']??null),'api:'.$token->id.':'.$idempotencyKey);
        $this->audit->log($token->shopId,'api_token',$token->id,'api.enrolment_created','enrolment',(int)$enrolment['id'],['course_id'=>$courseId,'customer_id'=>$customerId]);
        return ['status'=>201,'payload'=>['data'=>$enrolment]];
    }
    public function suspendEnrolment(ApiToken $token,int $enrolmentId): array { return $this->changeEnrolment($token,$enrolmentId,'suspended'); }
    public function cancelEnrolment(ApiToken $token,int $enrolmentId): array { return $this->changeEnrolment($token,$enrolmentId,'cancelled'); }
    private function changeEnrolment(ApiToken $token,int $enrolmentId,string $status): array {
        $enrolment=$this->repository->updateEnrolmentStatus($token->shopId,$enrolmentId,$status);
        if ($enrolment===null) { throw new ApiException('not_found','Enrolment not found.',404); }
        $this->audit->log($token->shopId,'api_token',$token->id,'api.enrolment_'.$status,'enrolment',$enrolmentId,[]);
        return ['status'=>200,'payload'=>['data'=>$enrolment]];
    }
    public function queueNotification(ApiToken $token,array $body,string $idempotencyKey): array {
        $customerId=(int)($body['customer_id']??0);
        $message=trim((string)($body['body']??''));
        $channels=is_array($body['channels']??null)?array_values(array_intersect($body['channels'],['email','internal','whatsapp'])):['email','internal'];
        if ($customerId<=0||$message==='') { throw new ApiException('validation_error','customer_id and body are required.',422); }
        if ($channels===[]) { throw new ApiException('validation_error','At least one valid channel is required.',422); }
        $result=$this->repository->queueNotification($token->shopId,$customerId,$message,$channels,'api:'.$token->id.':'.$idempotencyKey);
        $this->audit->log($token->shopId,'api_token',$token->id,'api.notification_queued','notification',null,['customer_id'=>$customerId,'channels'=>$channels]);
        return ['status'=>202,'payload'=>['data'=>$result]];
    }
    public function grantRole(ApiToken $token,int $customerId,array $body): array {
        $role=(string)($body['role']??'');
        $courseId=(int)($body['course_id']??0);
        if (!in_array($role,['student','teacher','manager'],true)) { throw new ApiException('validation_error','role must be student, teacher or manager.',422); }
        $result=$this->repository->grantRole($token->shopId,$customerId,$role,$courseId);
        $this->audit->log($token->shopId,'api_token',$token->id,'api.role_granted','identity_role',null,['customer_id'=>$customerId,'role'=>$role,'course_id'=>$courseId]);
        return ['status'=>201,'payload'=>['data'=>$result]];
    }
    private function date(mixed $value): ?string {
        if ($value===null||$value==='') { return null; }
        try { return (new \DateTimeImmutable((string)$value))->format('Y-m-d H:i:s'); }
        catch (\Throwable) { throw new ApiException('validation_error','Invalid date value.',422); }
    }
}
