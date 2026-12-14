<?php
declare(strict_types=1);
namespace Pslms\Media\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid MediaItem no padrao .ai Component/Grid. */
final class MediaItemGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_media_mediaitem';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('MediaItem', [], 'Modules.Pslmsmedia.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_media_bulk'))->setOptions(['bulk_field'=>'id_pslms_media_item']))
            ->add((new DataColumn('id_pslms_media_item'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_media_item']))
            ->add((new DataColumn('title'))->setName($this->trans('title', [], 'Modules.Pslmsmedia.Admin'))->setOptions(['field'=>'title']))
            ->add((new DataColumn('kind'))->setName($this->trans('kind', [], 'Modules.Pslmsmedia.Admin'))->setOptions(['field'=>'kind']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('title', TextType::class))->setAssociatedColumn('title')->setTypeOptions(['required'=>false]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
