<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
use Pslms\Api\Domain\Port\AuditLoggerInterface;
use Pslms\Api\Domain\Port\WebhookHttpClientInterface;
use Pslms\Api\Domain\Port\WebhookRepositoryInterface;
final class WebhookService {
    public const EVENTS=[
        'student.enrolled','enrolment.suspended','enrolment.cancelled','activity.completed',
        'quiz.graded','grade.posted','media.completed','course.completed','certificate.issued','webhook.test',
    ];
    public function __construct(
        private readonly WebhookRepositoryInterface $repository,
        private readonly WebhookSecretCipher $cipher,
        private readonly WebhookSigner $signer,
        private readonly WebhookHttpClientInterface $httpClient,
        private readonly AuditLoggerInterface $audit,
        private readonly int $maxAttempts=5,
    ) {}
    /** @param string[] $events @return array{id:int,secret:string} */
    public function createEndpoint(int $shopId,string $name,string $url,array $events,?int $actorId=null): array {
        $events=array_values(array_intersect($events,self::EVENTS));
        if ($events===[]) { throw new ApiException('validation_error','At least one valid webhook event is required.',422); }
        $secret='whsec_'.bin2hex(random_bytes(32));
        $id=$this->repository->saveEndpoint(new WebhookEndpoint($shopId,$name,$url,$events,$this->cipher->encrypt($secret),true));
        $this->audit->log($shopId,'employee',$actorId,'webhook.endpoint_created','webhook_endpoint',$id,['name'=>$name,'events'=>$events]);
        return ['id'=>$id,'secret'=>$secret];
    }
    public function testEndpoint(int $shopId,int $endpointId,?int $actorId=null): int {
        $endpoint=$this->repository->findEndpoint($shopId,$endpointId);
        if ($endpoint===null) { throw new ApiException('not_found','Webhook endpoint not found.',404); }
        $deliveryId=$this->repository->enqueueManual($endpoint,'webhook.test',['shop_id'=>$shopId,'message'=>'PSLMS webhook test']);
        $this->audit->log($shopId,'employee',$actorId,'webhook.test_queued','webhook_endpoint',$endpointId,['delivery_id'=>$deliveryId]);
        return $deliveryId;
    }
    /** @return array{queued:int,sent:int,retried:int,failed:int} */
    public function dispatch(int $shopId,int $limit=100): array {
        $queued=$this->repository->enqueueFromOutbox($shopId,$limit);
        $result=['queued'=>$queued,'sent'=>0,'retried'=>0,'failed'=>0];
        $endpoints=[];
        foreach ($this->repository->endpoints($shopId) as $endpoint) { $endpoints[$endpoint->id]=$endpoint; }
        foreach ($this->repository->dueDeliveries($shopId,$limit) as $delivery) {
            $endpoint=$endpoints[$delivery->endpointId]??null;
            if ($endpoint===null||!$endpoint->active) {
                $this->repository->markFailed($shopId,$delivery->id??0,null,'Endpoint inactive or missing.');
                $result['failed']++; continue;
            }
            $body=json_encode([
                'id'=>$delivery->id,'event'=>$delivery->eventName,'shop_id'=>$shopId,
                'created_at'=>gmdate('c'),'data'=>$delivery->payload,
            ],JSON_THROW_ON_ERROR);
            $timestamp=time();
            try {
                $secret=$this->cipher->decrypt($endpoint->secretCiphertext);
                $status=$this->httpClient->post($endpoint->url,$body,[
                    'Content-Type'=>'application/json',
                    'X-Pslms-Event'=>$delivery->eventName,
                    'X-Pslms-Delivery'=>(string)$delivery->id,
                    'X-Pslms-Timestamp'=>(string)$timestamp,
                    'X-Pslms-Signature'=>$this->signer->signature($secret,$timestamp,$body),
                ]);
                if ($status>=200&&$status<300) {
                    $this->repository->markDelivered($shopId,$delivery->id??0,$status);
                    $result['sent']++;
                } else {
                    $this->retryOrFail($shopId,$delivery,$status,'HTTP '.$status,$result);
                }
            } catch (\Throwable $e) {
                $this->retryOrFail($shopId,$delivery,null,$e->getMessage(),$result);
            }
        }
        return $result;
    }
    private function retryOrFail(int $shopId,WebhookDelivery $delivery,?int $status,string $error,array &$result): void {
        if ($delivery->attempts+1>=$this->maxAttempts) {
            $this->repository->markFailed($shopId,$delivery->id??0,$status,$error);
            $result['failed']++;
        } else {
            $delay=[1,5,15,60,240][$delivery->attempts]??240;
            $this->repository->markRetry($shopId,$delivery->id??0,$status,$error,$delay);
            $result['retried']++;
        }
    }
}
