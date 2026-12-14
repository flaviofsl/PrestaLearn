<?php
declare(strict_types=1);
namespace Pslms\Grade\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class GradeItemFilters extends Filters {
    protected $filterId=GradeItemGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_grade_item','sortOrder'=>'ASC','filters'=>[]]; }
}
