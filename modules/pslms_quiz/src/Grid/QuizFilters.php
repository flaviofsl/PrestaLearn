<?php
declare(strict_types=1);
namespace Pslms\Quiz\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class QuizFilters extends Filters {
    protected $filterId=QuizGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_quiz','sortOrder'=>'ASC','filters'=>[]]; }
}
