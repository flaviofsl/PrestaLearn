<?php
declare(strict_types=1);
namespace Pslms\Identity\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class IdentityProfileFilters extends Filters {
    protected $filterId=IdentityProfileGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_identity_profile','sortOrder'=>'ASC','filters'=>[]]; }
}
