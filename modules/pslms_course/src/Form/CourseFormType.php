<?php
declare(strict_types=1);
namespace Pslms\Course\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
/** CRUD form type de curso no padrao .ai Component/Forms, com dominio de traducao proprio. */
final class CourseFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('title',TextType::class,['label'=>'Title','translation_domain'=>'Modules.Pslmscourse.Admin','constraints'=>[new NotBlank(),new Length(max:255)]])
            ->add('code',TextType::class,['label'=>'Code','translation_domain'=>'Modules.Pslmscourse.Admin','required'=>false,'constraints'=>[new Length(max:64)]])
            ->add('summary',TextareaType::class,['label'=>'Summary','translation_domain'=>'Modules.Pslmscourse.Admin','required'=>false])
            ->add('workload_minutes',IntegerType::class,['label'=>'Workload minutes','translation_domain'=>'Modules.Pslmscourse.Admin','required'=>false])
            ->add('visible',CheckboxType::class,['label'=>'Visible','translation_domain'=>'Modules.Pslmscourse.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void {
        $resolver->setDefaults(['translation_domain'=>'Modules.Pslmscourse.Admin']);
    }
}
