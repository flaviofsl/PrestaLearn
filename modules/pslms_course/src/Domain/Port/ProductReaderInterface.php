<?php
declare(strict_types=1);
namespace Pslms\Course\Domain\Port;
interface ProductReaderInterface {
    public function isVirtualProduct(int $shopId,int $productId): ?bool;
}
