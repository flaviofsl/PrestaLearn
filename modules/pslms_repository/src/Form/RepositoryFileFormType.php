<?php
declare(strict_types=1);
namespace Pslms\Repository\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type RepositoryFile no padrao .ai Component/Forms. */
final class RepositoryFileFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('original_name',TextType::class,['label'=>'original_name','translation_domain'=>'Modules.Pslmsrepository.Admin','required'=>false])
            ->add('scan_status',TextType::class,['label'=>'scan_status','translation_domain'=>'Modules.Pslmsrepository.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsrepository.Admin']); }
}
