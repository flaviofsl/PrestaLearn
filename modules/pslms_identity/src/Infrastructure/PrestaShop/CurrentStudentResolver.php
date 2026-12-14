<?php
declare(strict_types=1);
namespace Pslms\Identity\Infrastructure\PrestaShop;
final class CurrentStudentResolver {
    public function customerId(): ?int {
        $customer = \Context::getContext()->customer;
        if ($customer === null || !$customer->isLogged()) { return null; }
        return (int)$customer->id;
    }
    public function requireCustomerId(): int {
        $id = $this->customerId();
        if ($id === null) { throw new \DomainException('Customer is not logged in.'); }
        return $id;
    }
    public function shopId(): int { return (int)\Context::getContext()->shop->id; }
}
