<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400';

        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la recette',
                'attr' => ['class' => $inputClass],
                'label_attr' => ['class' => 'block font-medium mb-1'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['class' => $inputClass, 'rows' => 4],
                'label_attr' => ['class' => 'block font-medium mb-1'],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (en minutes)',
                'attr' => ['class' => $inputClass],
                'label_attr' => ['class' => 'block font-medium mb-1'],
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie',
                'attr' => ['class' => $inputClass],
                'label_attr' => ['class' => 'block font-medium mb-1'],
            ])
            ->add('difficulte', ChoiceType::class, [
                'label' => 'Difficulté',
                'choices' => [
                    'Facile' => 'Facile',
                    'Moyen' => 'Moyen',
                    'Difficile' => 'Difficile',
                ],
                'attr' => ['class' => $inputClass],
                'label_attr' => ['class' => 'block font-medium mb-1'],
            ])
            ->add('populaire', CheckboxType::class, [
                'label' => 'Recette populaire',
                'required' => false,
                'label_attr' => ['class' => 'ml-2 font-medium'],
            ])
            ->add('image', FileType::class, [
                'label' => 'Image (jpg, png ou webp, 2 Mo max)',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => $inputClass],
                'label_attr' => ['class' => 'block font-medium mb-1'],
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Merci d\'envoyer une image jpg, png ou webp.',
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
        ]);
    }
}