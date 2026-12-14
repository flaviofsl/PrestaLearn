<?php
declare(strict_types=1);
namespace Pslms\Activities\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class ActivityFilters extends Filters {
    protected $filterId=ActivityGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_activity','sortOrder'=>'ASC','filters'=>[]]; }
}
