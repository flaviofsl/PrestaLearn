<?php
declare(strict_types=1);
namespace Pslms\Media\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class MediaItemFilters extends Filters {
    protected $filterId=MediaItemGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_media_item','sortOrder'=>'ASC','filters'=>[]]; }
}
