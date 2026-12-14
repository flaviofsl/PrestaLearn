<?php
declare(strict_types=1);
namespace Pslms\Course\Grid;
use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\BulkActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DataColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
/** Grid de cursos no padrao .ai Component/Grid: coluna snake_case igual ao alias SQL, bulk primeiro e actions por ultimo. */
final class CourseGridDefinitionFactory extends AbstractGridDefinitionFactory {
    public const GRID_ID='pslms_course';
    protected function getId(): string { return self::GRID_ID; }
    protected function getName(): string { return $this->trans('Courses', [], 'Modules.Pslmscourse.Admin'); }
    protected function getColumns(): ColumnCollection {
        return (new ColumnCollection())
            ->add((new BulkActionColumn('pslms_course_bulk'))->setOptions(['bulk_field'=>'id_pslms_course']))
            ->add((new DataColumn('id_pslms_course'))->setName($this->trans('ID', [], 'Admin.Global'))->setOptions(['field'=>'id_pslms_course']))
            ->add((new DataColumn('title'))->setName($this->trans('Title', [], 'Modules.Pslmscourse.Admin'))->setOptions(['field'=>'title']))
            ->add((new DataColumn('code'))->setName($this->trans('Code', [], 'Modules.Pslmscourse.Admin'))->setOptions(['field'=>'code']))
            ->add((new DataColumn('visible'))->setName($this->trans('Visible', [], 'Modules.Pslmscourse.Admin'))->setOptions(['field'=>'visible']))
            ->add((new ActionColumn('actions'))->setName($this->trans('Actions', [], 'Admin.Global'))->setOptions(['actions'=>[]]));
    }
    protected function getFilters(): FilterCollection {
        return (new FilterCollection())
            ->add((new Filter('title', TextType::class))->setAssociatedColumn('title')->setTypeOptions(['required'=>false,'attr'=>['placeholder'=>$this->trans('Search title', [], 'Modules.Pslmscourse.Admin')]]))
            ->add((new Filter('actions', SearchAndResetType::class))->setAssociatedColumn('actions'));
    }
}
