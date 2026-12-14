<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Shop;
final class ShopId {
    public function __construct(public readonly int $value) {
        if ($value <= 0) { throw new \InvalidArgumentException('Shop id must be positive.'); }
    }
}
