<?php
declare(strict_types=1);
namespace Pslms\Communication\Form;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
/** CRUD form type Notification no padrao .ai Component/Forms. */
final class NotificationFormType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder,array $options): void {
        $builder
            ->add('event_name',TextType::class,['label'=>'event_name','translation_domain'=>'Modules.Pslmscommunication.Admin','required'=>false])
            ->add('channel',TextType::class,['label'=>'channel','translation_domain'=>'Modules.Pslmscommunication.Admin','required'=>false])
            ->add('status',TextType::class,['label'=>'status','translation_domain'=>'Modules.Pslmscommunication.Admin','required'=>false]);
    }
    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['translation_domain'=>'Modules.Pslmscommunication.Admin']); }
}
