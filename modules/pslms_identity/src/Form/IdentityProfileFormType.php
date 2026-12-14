<?php
declare(strict_types=1);
namespace Pslms\Identity\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type IdentityProfile no padrao .ai Component/Forms. */
final class IdentityProfileFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('display_name',TextType::class,['label'=>'display_name','translation_domain'=>'Modules.Pslmsidentity.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsidentity.Admin']); }
}
