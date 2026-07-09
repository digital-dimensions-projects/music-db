<?php

namespace App\Form;

use App\Entity\Artist;
use App\Entity\Publication;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Doctrine\ORM\EntityRepository;


class PublicationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'artist',
                EntityType::class,
                [
                    'label' => 'Musiker/Band',
                    'class' => Artist::class,
                    'query_builder' => function (EntityRepository $er) {
                        return $er->createQueryBuilder('a')
                            ->orderBy('a.name', 'ASC');
                    },
                    'choice_label' => function (Artist $artist) {
                        return $artist->getName();
                    }
                ]

            )

            ->add(
                'title',
                null,
                [
                    'label' => 'Albumtitel',
                    'constraints' => [
                        new Assert\NotBlank([
                            'message' => 'Bitte einen Titel angeben',
                        ]),

                    ]
                ]
            )

            ->add(
                'year',
                null,
                ['label' => 'Datum der Veröffentlichung']
            )
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Publication::class
        ]);
    }
}

