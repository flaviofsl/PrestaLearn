<?php
declare(strict_types=1);
namespace Pslms\Certificate\Grid;
use PrestaShop\PrestaShop\Core\Search\Filters;
final class CertificateFilters extends Filters {
    protected $filterId=CertificateGridDefinitionFactory::GRID_ID;
    public static function getDefaults(): array { return ['limit'=>50,'offset'=>0,'orderBy'=>'id_pslms_certificate','sortOrder'=>'ASC','filters'=>[]]; }
}
