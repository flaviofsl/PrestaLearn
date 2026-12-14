<?php
declare(strict_types=1);
namespace Pslms\Communication\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid Notification no padrao .ai Component/Grid. */
final class NotificationGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_communication_notification';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('Notification', [], 'Modules.Pslmscommunication.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_communication_bulk'))->setOptions(['bulk_field'=>'id_pslms_notification']))
            ->add((new DataColumn('id_pslms_notification'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_notification']))
            ->add((new DataColumn('event_name'))->setName($this->trans('event_name', [], 'Modules.Pslmscommunication.Admin'))->setOptions(['field'=>'event_name']))
            ->add((new DataColumn('channel'))->setName($this->trans('channel', [], 'Modules.Pslmscommunication.Admin'))->setOptions(['field'=>'channel']))
            ->add((new DataColumn('status'))->setName($this->trans('status', [], 'Modules.Pslmscommunication.Admin'))->setOptions(['field'=>'status']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('event_name', TextType::class))->setAssociatedColumn('event_name')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
