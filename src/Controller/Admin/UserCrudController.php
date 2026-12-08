<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\ChangePasswordType;
use App\Service\UserService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Override;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly UserService $userService,
    ) {}


    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('firstname'),
            TextField::new('lastname'),
            EmailField::new('email'),
            TextField::new('password')
                ->setFormType(RepeatedType::class)
                ->setFormTypeOptions([
                    'type' => PasswordType::class,
                'first_options'  => ['label' => 'Mot de passe', 'hash_property_path' => 'password'],
                'second_options' => ['label' => 'Confirmer le mot de passe'],
                'mapped' => false,
                ])
                ->onlyWhenCreating(),
            AssociationField::new('profilIcon')
            ->renderAsEmbeddedForm(ProfilIconCrudController::class, 'create_profilIcon_inside_an_user', 'edit_profilIcon_inside_an_user')
                ->hideOnIndex(),
            ImageField::new('icon')->setBasePath('/uploads/images')
                ->setUploadDir('public/uploads/images')
                ->hideOnIndex()
                ->setUploadedFileNamePattern('[uuid].[extension]'),
            ArrayField::new('roles')->hideOnIndex(),
        ];
    }

    #[Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
        ->setPageTitle('index', 'Liste des utilisateurs')
        ->setPageTitle('edit', 'Modifier une utilisateur')
        ->setPageTitle('new', 'Ajouter une utilisateur');
    }

    #[Override]
    public function configureActions(Actions $actions): Actions
    {
        $changePassword = Action::new(
            'changePassword',
            'Modifier le mot de passe',
            'fa fa-key'
        )
            ->linkToCrudAction('changePassword');


        return $actions
            // Nom des boutons page liste
            ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action->setIcon('fa-solid fa-plus')->setLabel('Ajouter');
            })
            ->update(Crud::PAGE_INDEX, Action::EDIT, function (Action $action) {
                return $action->setLabel('Modifier');
            })
            ->update(Crud::PAGE_INDEX, Action::DELETE, function (Action $action) {
                return $action->setLabel('Supprimer');
            })
            
            // Nom des boutons page modifier
            ->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, function (Action $action) {
                return $action->setLabel('Modifier');
            })
            ->remove(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE)

            // Nom des boutons page ajout
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, function (Action $action) {
                return $action->setLabel('Sauvegarder');
            })
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, function (Action $action){
                return $action->setLabel('Sauvegarder et continuer');
            })

            // Change password
            ->add(Crud::PAGE_INDEX, $changePassword)
            ->setPermission(Action::EDIT, 'ROLE_ADMIN');
    }

    #[AdminRoute(
        path: '/{id}/change-password',
        name: 'change_password',
        options: ['methods' => ['GET', 'POST']]
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function changePassword(
        #[MapEntity(id: 'id')] User $user,
        Request $request
    ): Response {
        
        $form=$this->createForm(ChangePasswordType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // TODO : récupérer la valeur de plainPassword.
            $plainPassword =$form->get('plainPassword')->getData();
            // Pour le moment, afficher seulement un flash indiquant
            // que le formulaire est valide (aucune écriture en base).
            $result= $this->userService->changePassword($user, $plainPassword);
                    
            $this->addFlash($result['type'], $result['message']);

            return $this->redirectToRoute('admin_user_change_password',['id'=> $user->getId()]);
            // return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin/user/change_password.html.twig', [
            'user' => $user,
            'form' =>$form,
        ]);
    }
}
