<?php
declare(strict_types=1);
namespace Pslms\Repository\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid RepositoryFile no padrao .ai Component/Grid. */
final class RepositoryFileGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_repository_repositoryfile';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('RepositoryFile', [], 'Modules.Pslmsrepository.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_repository_bulk'))->setOptions(['bulk_field'=>'id_pslms_file']))
            ->add((new DataColumn('id_pslms_file'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_file']))
            ->add((new DataColumn('original_name'))->setName($this->trans('original_name', [], 'Modules.Pslmsrepository.Admin'))->setOptions(['field'=>'original_name']))
            ->add((new DataColumn('scan_status'))->setName($this->trans('scan_status', [], 'Modules.Pslmsrepository.Admin'))->setOptions(['field'=>'scan_status']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('original_name', TextType::class))->setAssociatedColumn('original_name')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
