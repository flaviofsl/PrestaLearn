<?php
declare(strict_types=1);
namespace Pslms\Course\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class CourseFilters extends Filters {
    protected $filterId=CourseGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array {
        return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_course','sortOrder'=>'ASC','filters'=>[]];
    }
}
