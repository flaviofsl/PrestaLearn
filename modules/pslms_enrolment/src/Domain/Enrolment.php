<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
final class Enrolment {
    public const STATUS_PENDING='pending';
    public const STATUS_ACTIVE='active';
    public const STATUS_SUSPENDED='suspended';
    public const STATUS_EXPIRED='expired';
    public const STATUS_CANCELLED='cancelled';
    public const METHODS=['order','manual','cohort','meta','self','category','database','flatfile','guest','imsenterprise','ldap','lti'];
    public function __construct(
        public readonly int $shopId,
        public readonly int $courseId,
        public readonly int $customerId,
        public readonly string $method,
        public string $status,
        public readonly string $sourceType='',
        public readonly string $sourceId='',
        public readonly ?int $orderId=null,
        public readonly ?int $orderDetailId=null,
        public readonly ?\DateTimeImmutable $startsAt=null,
        public readonly ?\DateTimeImmutable $endsAt=null,
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||$courseId<=0||$customerId<=0) { throw new \InvalidArgumentException('Shop, course and customer are required.'); }
        if (!in_array($method,self::METHODS,true)) { throw new \InvalidArgumentException('Invalid enrolment method.'); }
        if (!in_array($status,[self::STATUS_PENDING,self::STATUS_ACTIVE,self::STATUS_SUSPENDED,self::STATUS_EXPIRED,self::STATUS_CANCELLED],true)) { throw new \InvalidArgumentException('Invalid enrolment status.'); }
    }
    public function isActiveAt(\DateTimeImmutable $now): bool {
        return $this->status===self::STATUS_ACTIVE && ($this->startsAt===null||$now>=$this->startsAt) && ($this->endsAt===null||$now<=$this->endsAt);
    }
    public function denyReasonAt(\DateTimeImmutable $now): ?string {
        if ($this->status!==self::STATUS_ACTIVE) { return 'enrolment_'.$this->status; }
        if ($this->startsAt!==null && $now<$this->startsAt) { return 'enrolment_not_started'; }
        if ($this->endsAt!==null && $now>$this->endsAt) { return 'enrolment_expired'; }
        return null;
    }
}
