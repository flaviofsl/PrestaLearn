<?php
declare(strict_types=1);
namespace Pslms\Api\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class ApiTokenFilters extends Filters {
    protected $filterId=ApiTokenGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_api_token','sortOrder'=>'ASC','filters'=>[]]; }
}
