<?php
declare(strict_types=1);
namespace Pslms\Communication\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class NotificationFilters extends Filters {
    protected $filterId=NotificationGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_notification','sortOrder'=>'ASC','filters'=>[]]; }
}
