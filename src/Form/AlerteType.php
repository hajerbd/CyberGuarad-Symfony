<?php

namespace App\Form;

use App\Entity\Alerte;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Enum\Severite;
use App\Entity\Asset;
use App\Enum\StatutAlerte;

class AlerteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null, ['empty_data' => ''])
            ->add('description', null, ['empty_data' => ''])
            ->add('source', null, ['empty_data' => ''])
            ->add('severite', EnumType::class, ['class' => Severite::class])
            ->add('statut', EnumType::class, ['class' => StatutAlerte::class])
            ->add('asset', EntityType::class, ['class' => Asset::class, 'choice_label' => 'nomHote']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Alerte::class]);
    }
}
