<?php
declare(strict_types=1);
namespace Pslms\Engagement\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class BadgeFilters extends Filters {
    protected $filterId=BadgeGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_badge','sortOrder'=>'ASC','filters'=>[]]; }
}
