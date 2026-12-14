<?php
declare(strict_types=1);
namespace Pslms\Engagement\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type Badge no padrao .ai Component/Forms. */
final class BadgeFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('title',TextType::class,['label'=>'title','translation_domain'=>'Modules.Pslmsengagement.Admin','required'=>false])
            ->add('criteria_type',TextType::class,['label'=>'criteria_type','translation_domain'=>'Modules.Pslmsengagement.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsengagement.Admin']); }
}
