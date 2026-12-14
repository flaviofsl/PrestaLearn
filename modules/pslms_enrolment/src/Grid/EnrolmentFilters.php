<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class EnrolmentFilters extends Filters {
    protected $filterId=EnrolmentGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_enrolment','sortOrder'=>'ASC','filters'=>[]]; }
}
