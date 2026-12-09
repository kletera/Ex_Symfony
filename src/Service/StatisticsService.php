<?php

namespace App\Service;

use App\DTO\DashboardStatsDTO;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly UserRepository $userRepository,
    ) {}

    public function getDashboardStats(): DashboardStatsDTO
    {
        $totalBooks = $this->bookRepository->countBooks();
        $reservedBooks = $this->bookRepository->countReservedBooks();

        // TODO : calculer le taux, y compris si $totalBooks vaut 0.   
        $reservationRate=$reservedBooks>0 ? ($reservedBooks/$totalBooks)*100 : 0;
        // TODO : récupérer les autres indicateurs et normaliser les tableaux.
        $unreservedBooks= $this->bookRepository->countUnreservedBooks();
        $totalReservations=$this->bookRepository->countReservations();
        $totalUsers=$this->userRepository->countUser();
        $totalCategories=$this->categoryRepository->countCategory();

        $booksByCategory = array_map(
            fn (array $row): array => [
                'category' => (string) $row['category'],
                'total' => (int) $row['total'],
            ],
            $this->bookRepository->countBooksByCategory()
        );

        $topReservedBooks = array_map(
            fn (array $row): array => [
                'id' => (int) $row['id'],
                'title' => (string) $row['title'],
                'total' => (int) $row['total'],
            ],
            $this->bookRepository->findTopReservedBooks()
        );
        // TODO : construire et retourner le DTO (arguments nommés conseillés).
        return new DashboardStatsDTO(
            totalBooks:$totalBooks,
            reservedBooks:$reservedBooks,
            unreservedBooks:$unreservedBooks,
            totalReservations:$totalReservations,
            totalUsers:$totalUsers,
            totalCategories:$totalCategories,
            reservationRate:$reservationRate,
            booksByCategory:$booksByCategory,
            topReservedBooks:$topReservedBooks,
        );
    }
}