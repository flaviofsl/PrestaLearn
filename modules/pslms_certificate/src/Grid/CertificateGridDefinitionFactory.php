<?php
declare(strict_types=1);
namespace Pslms\Certificate\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid Certificate no padrao .ai Component/Grid. */
final class CertificateGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_certificate_certificate';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('Certificate', [], 'Modules.Pslmscertificate.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_certificate_bulk'))->setOptions(['bulk_field'=>'id_pslms_certificate']))
            ->add((new DataColumn('id_pslms_certificate'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_certificate']))
            ->add((new DataColumn('code'))->setName($this->trans('code', [], 'Modules.Pslmscertificate.Admin'))->setOptions(['field'=>'code']))
            ->add((new DataColumn('status'))->setName($this->trans('status', [], 'Modules.Pslmscertificate.Admin'))->setOptions(['field'=>'status']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('code', TextType::class))->setAssociatedColumn('code')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
