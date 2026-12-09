<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('plainPassword', RepeatedType::class, [
            'type' => PasswordType::class,
            'first_options'  => ['label' => 'Mot de passe', 'hash_property_path' => 'password'],
            'second_options' => ['label' => 'Confirmer le mot de passe'],
            'mapped' => false,
            'constraints' => [
                new NotBlank(
                    message: 'Veuillez saisir un mot de passe.',
                ),
                new Length(
                    min: 12,
                    minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.',
                    // max length allowed by Symfony for security reasons
                    max: 4096,
                ),
            ]
        ])
        ->add('save', SubmitType::class,[
                'label'=> "Enregistrer"
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'method' => 'POST',
            'csrf_protection' => true,
            'csrf_token_id' => 'admin_change_password',
        ]);
    }
}
