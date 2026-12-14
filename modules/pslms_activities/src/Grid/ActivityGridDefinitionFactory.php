<?php
declare(strict_types=1);
namespace Pslms\Activities\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid Activity no padrao .ai Component/Grid. */
final class ActivityGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_activities_activity';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('Activity', [], 'Modules.Pslmsactivities.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_activities_bulk'))->setOptions(['bulk_field'=>'id_pslms_activity']))
            ->add((new DataColumn('id_pslms_activity'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_activity']))
            ->add((new DataColumn('title'))->setName($this->trans('title', [], 'Modules.Pslmsactivities.Admin'))->setOptions(['field'=>'title']))
            ->add((new DataColumn('type'))->setName($this->trans('type', [], 'Modules.Pslmsactivities.Admin'))->setOptions(['field'=>'type']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('title', TextType::class))->setAssociatedColumn('title')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
