<?php

namespace App\DTO;

final readonly class DashboardStatsDTO
{
    /**
     * @param list<array{category: string,total: int|string}> $booksByCategory
     *
     * @param list<array{ id: int|string, title: string, total: int|string}> $topReservedBooks
     */
    public function __construct(
        public ?int $totalBooks = null,
        public ?int $reservedBooks = null,
        public ?int $unreservedBooks = null,
        public ?int $totalReservations = null,
        public ?int $totalUsers = null,
        public ?int $totalCategories = null,
        public ?float $reservationRate = null,
        public ?array $booksByCategory = [],
        public ?array $topReservedBooks = [],
    ) {}
}
