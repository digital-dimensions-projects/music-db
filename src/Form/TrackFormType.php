<?php

namespace App\Form;

use App\Entity\Publication;
use App\Entity\Genre;
use App\Entity\Track;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Doctrine\ORM\EntityRepository;


class TrackFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'publication',
                EntityType::class,
                [
                    'label' => 'Album',
                    'class' => Publication::class,
                    'query_builder' => function (EntityRepository $er) {
                        return $er->createQueryBuilder('a')
                            ->orderBy('a.title', 'ASC');
                    },
                    'choice_label' => function (Publication $publication) {
                        return $publication->getTitle();
                    },
                ]
            )

            ->add(
                'name',
                null,
                [
                    'label' => 'Titel',
                    'constraints' => [
                        new Assert\NotBlank([
                            'message' => 'Bitte einen Titel angeben',
                        ]),
                        new Assert\Length([
                            'max' => 200,
                            'maxMessage' => 'Der Titel darf maximal {{ limit }} Zeichen lang sein.',
                        ]),
                    ]
                ]
            )

            ->add(
                'composer',
                null,
                [
                    'label' => 'Komponist',
                    'constraints' => [
                        new Assert\Length([
                            'max' => 200,
                            'maxMessage' => 'Der Titel darf maximal {{ limit }} Zeichen lang sein.',
                        ]),
                    ]
                ]
            )

            ->add(
                'duration',
                null,
                [
                    'label' => 'Länge in ms',
                ]
            )

            ->add(
                'genre',
                EntityType::class,
                [
                    'label' => 'Genre',
                    'class' => Genre::class,
                    'choice_label' => function (Genre $genre) {
                        return $genre->getName();
                    },
                ]
            )
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Track::class
        ]);
    }
}

