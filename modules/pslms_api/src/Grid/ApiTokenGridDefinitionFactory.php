<?php
declare(strict_types=1);
namespace Pslms\Api\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid ApiToken no padrao .ai Component/Grid. */
final class ApiTokenGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_api_apitoken';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('ApiToken', [], 'Modules.Pslmsapi.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_api_bulk'))->setOptions(['bulk_field'=>'id_pslms_api_token']))
            ->add((new DataColumn('id_pslms_api_token'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_api_token']))
            ->add((new DataColumn('name'))->setName($this->trans('name', [], 'Modules.Pslmsapi.Admin'))->setOptions(['field'=>'name']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('name', TextType::class))->setAssociatedColumn('name')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
