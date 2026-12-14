<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid Enrolment no padrao .ai Component/Grid. */
final class EnrolmentGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_enrolment_enrolment';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('Enrolment', [], 'Modules.Pslmsenrolment.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_enrolment_bulk'))->setOptions(['bulk_field'=>'id_pslms_enrolment']))
            ->add((new DataColumn('id_pslms_enrolment'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_enrolment']))
            ->add((new DataColumn('status'))->setName($this->trans('status', [], 'Modules.Pslmsenrolment.Admin'))->setOptions(['field'=>'status']))
            ->add((new DataColumn('method'))->setName($this->trans('method', [], 'Modules.Pslmsenrolment.Admin'))->setOptions(['field'=>'method']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('status', TextType::class))->setAssociatedColumn('status')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
