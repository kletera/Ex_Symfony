<?php

namespace App\Controller\Admin;

use App\Repository\BookRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;


#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    
    public function __construct(
         private readonly BookRepository $bookRepo,
    ){}

    public function index( ): Response
    {
        // $url = $this->adminUrlGenerator
        // ->setController(CategoryCrudController::class)
        // ->generateUrl();
        return $this->render('admin/dashboard.html.twig',[
            'nblivre' => $this->bookRepo->countBooks(),
            'nblivreReB' => $this->bookRepo->countReservedBooks(),
            'nblivreRe' => $this->bookRepo->countReservations(),
            'nblivreUn' => $this->bookRepo->countUnreservedBooks(),
            'nbBooksByCategory'=> $this->bookRepo->countBooksByCategory(),
            'findTopReservedBooks'=>$this->bookRepo->findTopReservedBooks(),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Ex Symfony')
            // ->setTheme(Theme::new()
            //     ->primaryColor('emerald')
            //     ->radius('lg')
            //     ->spacing('md')
            //     ->grays('zinc')
            //     ->font(base: Font::IbmPlexSans))
            ;
            
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(BookCrudController::class, 'Book', 'fa-solid fa-book');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Category', 'fa-solid fa-tag');
        yield MenuItem::linkTo(UserCrudController::class, 'User', 'fa-regular fa-user');
        yield MenuItem::linkTo(ProfilIconCrudController::class, 'ProfilIcon', 'fa-solid fa-icons');
    }
}