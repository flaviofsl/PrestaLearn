<?php
declare(strict_types=1);
namespace Pslms\Grade\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid GradeItem no padrao .ai Component/Grid. */
final class GradeItemGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_grade_gradeitem';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('GradeItem', [], 'Modules.Pslmsgrade.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_grade_bulk'))->setOptions(['bulk_field'=>'id_pslms_grade_item']))
            ->add((new DataColumn('id_pslms_grade_item'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_grade_item']))
            ->add((new DataColumn('title'))->setName($this->trans('title', [], 'Modules.Pslmsgrade.Admin'))->setOptions(['field'=>'title']))
            ->add((new DataColumn('source_type'))->setName($this->trans('source_type', [], 'Modules.Pslmsgrade.Admin'))->setOptions(['field'=>'source_type']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('title', TextType::class))->setAssociatedColumn('title')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
