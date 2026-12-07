<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProfileType extends AbstractType{
    public function buildForm(FormBuilderInterface $builder, array $options): void{
        $builder
        ->add('firstname', TextType::class, [
            'label' => 'Prénom',
            'required' => true,
        ])
        ->add('lastname', TextType::class, [
            'label' => 'Nom',
            'required' => true,
        ])
        ->add('email', EmailType::class, [
            'label' => 'E-mail actuelle',
            'required' => true,
            'disabled' => true,
        ])
        ->add('update_email', EmailType::class, [
            'label' => 'Nouvelle e-mail',
            'mapped' => false,
            'required' => false,
        ])
        ->add('icon', TextType::class, [
            'label' => 'Icon actuel',
            'required' => false,
            'disabled' => true,
        ])
        ->add('newIcon', FileType::class, [
            'label'=> 'Importer une nouvelle image de profile',
            'mapped' => false,
            'required' => false,
            'constraints' => [
                new Assert\File(
                    maxSize : '1024k',
                    extensions : ['png', 'jpeg', 'jpg'],
                    extensionsMessage : 'Merci de téléverser une image PNG, JPG ou JPEG valide.',
                )
            ],
        ])

        ->add('save', SubmitType::class, [
            'label'=> "Editer",
            'attr' => ['class' => 'btn mt-2'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}