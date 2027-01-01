<?php

namespace App\Form;

use App\Entity\Incident;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Enum\Severite;
use App\Entity\Utilisateur;
use App\Enum\StatutIncident;

class IncidentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null, ['empty_data' => ''])
            ->add('severite', EnumType::class, ['class' => Severite::class])
            ->add('statut', EnumType::class, ['class' => StatutIncident::class])
            ->add('resumeCloture')
            ->add('analyste', EntityType::class, ['class' => Utilisateur::class, 'choice_label' => 'email', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Incident::class]);
    }
}
