<?php
declare(strict_types=1);
namespace Pslms\Activities\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type Activity no padrao .ai Component/Forms. */
final class ActivityFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('title',TextType::class,['label'=>'title','translation_domain'=>'Modules.Pslmsactivities.Admin','required'=>false])
            ->add('type',TextType::class,['label'=>'type','translation_domain'=>'Modules.Pslmsactivities.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsactivities.Admin']); }
}
