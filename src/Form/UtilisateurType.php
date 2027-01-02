<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class UtilisateurType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $isEdit = $options['is_edit'];

        $builder
            ->add('prenom', TextType::class, [
                'label' => 'First name',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Length(max: 100),
                ],
            ])

            ->add('nom', TextType::class, [
                'label' => 'Last name',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Length(max: 100),
                ],
            ])

            ->add('email', EmailType::class, [
                'label' => 'Email address',
                'constraints' => [
                    new Assert\NotBlank(),
                    new Assert\Email(),
                    new Assert\Length(max: 180),
                ],
            ])

            ->add('plainPassword', PasswordType::class, [
                'label' => $isEdit
                    ? 'New password (leave empty to keep current password)'
                    : 'Temporary password',

                'mapped' => false,
                'required' => !$isEdit,

                'constraints' => $isEdit
                    ? [
                        new Assert\Length(
                            min: 12,
                            minMessage: 'Password must contain at least 12 characters.'
                        ),
                    ]
                    : [
                        new Assert\NotBlank(
                            message: 'Password is required.'
                        ),
                        new Assert\Length(
                            min: 12,
                            minMessage: 'Password must contain at least 12 characters.'
                        ),
                    ],

                'attr' => [
                    'autocomplete' => 'new-password',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'is_edit' => false,
        ]);

        $resolver->setAllowedTypes('is_edit', 'bool');
    }
}
