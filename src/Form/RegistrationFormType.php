<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(
                'email',
                null,
                [
                    'attr' => [
                        'autofocus' => true,

                    ]
                ]
            )


            // ->add('agreeTerms', CheckboxType::class, [
            //     'label' => 'Nutzungsbestimmungen',
            //     'mapped' => false,
            //     'constraints' => [
            //         new IsTrue([
            //             'message' => 'Bitte den Nutzungsbedingungen zustimmen.',
            //         ]),
            //     ],
            // ])

            ->add('plainPassword', PasswordType::class, [
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'label' => 'Passwort',
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Bitte Passwort eingeben.',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Das Passwort muss mindestens {{ limit }} Zeichen lang sein.',
                        'max' => 100,
                        'maxMessage' => 'Das Passwort darf höchstens {{ limit }} Zeichen lang sein.',
                    ]),
                ],
            ])

            ->add('first_name', null, [
                'label' => 'Vorname',
                'required' => true,
                'attr' => [
                    'class' => 'input'
                ]
            ])

            ->add('last_name', null, [
                'label' => 'Nachname',
                'required' => true,
                'attr' => [
                    'class' => 'input'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
