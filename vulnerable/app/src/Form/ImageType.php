<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;

class ImageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('image', FileType::class, [
                // Seules de vraies images sont acceptées : le type MIME est lu dans
                // le contenu du fichier (pas dans son nom), et l'image doit être lisible.
                'constraints' => [
                    new NotNull(['message' => 'Veuillez choisir une image.']),
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
                        'mimeTypesMessage' => 'Seules les images JPEG, PNG, GIF ou WEBP sont acceptées.',
                    ]),
                ],
                'attr' => [
                    'class' => 'block w-full text-sm text-gray-700 border border-gray-300 rounded-lg p-2.5',
                    'accept' => 'image/jpeg,image/png,image/gif,image/webp',
                ],
            ])
            ->add('save', SubmitType::class, [
                'attr' => ['class' => 'bg-blue-500 hover:bg-blue-700 text-white font-bold p-2 rounded']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configurez ici d'autres options par défaut si nécessaire
        ]);
    }
}
