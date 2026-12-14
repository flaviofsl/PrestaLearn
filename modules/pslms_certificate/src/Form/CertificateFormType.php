<?php
declare(strict_types=1);
namespace Pslms\Certificate\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type Certificate no padrao .ai Component/Forms. */
final class CertificateFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('code',TextType::class,['label'=>'code','translation_domain'=>'Modules.Pslmscertificate.Admin','required'=>false])
            ->add('status',TextType::class,['label'=>'status','translation_domain'=>'Modules.Pslmscertificate.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmscertificate.Admin']); }
}
