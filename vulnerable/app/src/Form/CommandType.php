<?php
namespace App\Form;

use App\Constants\Enums\CommandEnums;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommandType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Liste fermée : seules les valeurs de CommandEnums sont acceptées
            ->add('commande', EnumType::class, [
                'class' => CommandEnums::class,
                'choice_label' => fn (CommandEnums $choix) => $choix->value,
                'label' => 'Commande',
                'required' => true,
                'attr' => [
                    'class' => 'border border-gray-300 rounded p-2 w-full',
                ],
            ])
            ->add('submit', SubmitType::class, [
                'attr' => [
                    'class' => 'inline-block bg-blue-500 hover:bg-blue-700 text-white p-2 rounded',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
