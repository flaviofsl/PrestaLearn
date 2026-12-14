<?php
declare(strict_types=1);
namespace Pslms\Media\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type MediaItem no padrao .ai Component/Forms. */
final class MediaItemFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('title',TextType::class,['label'=>'title','translation_domain'=>'Modules.Pslmsmedia.Admin','required'=>false])
            ->add('kind',TextType::class,['label'=>'kind','translation_domain'=>'Modules.Pslmsmedia.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsmedia.Admin']); }
}
