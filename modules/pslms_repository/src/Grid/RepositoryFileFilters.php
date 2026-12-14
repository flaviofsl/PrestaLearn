<?php
declare(strict_types=1);
namespace Pslms\Repository\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class RepositoryFileFilters extends Filters {
    protected $filterId=RepositoryFileGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_file','sortOrder'=>'ASC','filters'=>[]]; }
}
