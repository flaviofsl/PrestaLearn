<?php
declare(strict_types=1);
namespace Pslms\Core\Infrastructure\PrestaShop;
use Pslms\Core\Domain\Shop\ShopId;
/** Resolve a loja uma vez na borda. O dominio recebe ShopId explicito. */
final class ShopContextResolver {
    public function current(): ShopId {
        $id = (int) \Context::getContext()->shop->id;
        return new ShopId($id);
    }
}
