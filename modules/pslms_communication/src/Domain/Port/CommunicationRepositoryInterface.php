<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain\Port;
use Pslms\Communication\Domain\Notification;
use Pslms\Communication\Domain\NotificationTemplate;
interface CommunicationRepositoryInterface {
    public function saveTemplate(NotificationTemplate $template): int;
    public function findTemplate(int $shopId,string $eventName,string $channel): ?NotificationTemplate;
    /** @return NotificationTemplate[] */
    public function templates(int $shopId): array;
    /** Retorna id, ou null se dedupe ja existia. */
    public function enqueue(Notification $notification): ?int;
    /** @return Notification[] */
    public function due(int $shopId,int $limit=100): array;
    public function markSent(int $shopId,int $notificationId): void;
    public function markFailed(int $shopId,int $notificationId,string $error): void;
    public function markSkipped(int $shopId,int $notificationId,string $reason): void;
    /** @return Notification[] */
    public function recent(int $shopId,int $limit=100): array;
    public function preference(int $shopId,int $customerId,string $channel): bool;
    public function savePreference(int $shopId,int $customerId,string $channel,bool $enabled): void;
    public function saveInternalMessage(int $shopId,int $customerId,string $subject,string $body): int;
    /** @return array<int,array{id:int,subject:string,body:string,read_at:?string,created_at:string}> */
    public function internalMessages(int $shopId,int $customerId): array;
    public function markInternalRead(int $shopId,int $customerId,int $messageId): void;
    /** @return array{email:string,name:string,phone:string}|null */
    public function customerContact(int $shopId,int $customerId): ?array;
}
