<?php
declare(strict_types=1);
namespace Pslms\Identity\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid IdentityProfile no padrao .ai Component/Grid. */
final class IdentityProfileGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_identity_identityprofile';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('IdentityProfile', [], 'Modules.Pslmsidentity.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_identity_bulk'))->setOptions(['bulk_field'=>'id_pslms_identity_profile']))
            ->add((new DataColumn('id_pslms_identity_profile'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_identity_profile']))
            ->add((new DataColumn('display_name'))->setName($this->trans('display_name', [], 'Modules.Pslmsidentity.Admin'))->setOptions(['field'=>'display_name']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('display_name', TextType::class))->setAssociatedColumn('display_name')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
