<?php
declare(strict_types=1);
namespace Pslms\Quiz\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type Quiz no padrao .ai Component/Forms. */
final class QuizFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('title',TextType::class,['label'=>'title','translation_domain'=>'Modules.Pslmsquiz.Admin','required'=>false])
            ->add('visible',TextType::class,['label'=>'visible','translation_domain'=>'Modules.Pslmsquiz.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmsquiz.Admin']); }
}
