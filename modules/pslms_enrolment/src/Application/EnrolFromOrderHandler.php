<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
use Pslms\Enrolment\Domain\Port\OrderReaderInterface;
/** Pedido pago gera matricula. Reprocessar nao duplica nem estende prazo. */
final class EnrolFromOrderHandler {
    public function __construct(
        private readonly OrderReaderInterface $orders,
        private readonly CourseCatalogInterface $catalog,
        private readonly EnrolmentService $enrolments,
    ) {}
    /** @return Enrolment[] */
    public function __invoke(int $orderId): array {
        $order = $this->orders->order($orderId);
        if ($order === null || !$order->paid) { return []; }
        $created = [];
        foreach ($order->items as $item) {
            foreach ($this->catalog->coursesByProduct($order->shopId,$item['productId'],$item['productAttributeId']) as $course) {
                $created[] = $this->enrolments->enrol(
                    $order->shopId,$course->courseId,$order->customerId,'order','order_detail',(string)$item['orderDetailId'],
                    $course->accessDays,$order->orderId,$item['orderDetailId'],null,'order',null
                );
            }
        }
        return $created;
    }
}
