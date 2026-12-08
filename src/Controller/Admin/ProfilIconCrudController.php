<?php

namespace App\Controller\Admin;

use App\Entity\ProfilIcon;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Override;

class ProfilIconCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ProfilIcon::class;
    }

   
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            ImageField::new('url')->setBasePath('/uploads/images')
                ->setUploadDir('public/uploads/images')
                ->hideOnIndex()
                ->setUploadedFileNamePattern('[uuid].[extension]'),
            TextField::new('name'),
            TextField::new('alt'),
        ];
    }

    #[Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
        ->setPageTitle('index', 'Liste des icons des utilisateurs')
        ->setPageTitle('edit', 'Modifier une icone')
        ->setPageTitle('new', 'Ajouter une icone');
    }

    #[Override]
    public function configureActions(Actions $actions): Actions
    {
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
            });
    }
}
