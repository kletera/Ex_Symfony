<?php

namespace App\Repository;

use App\DTO\BookListDto;
use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

//    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findByTitle(string $title): array{
        return $this->createQueryBuilder('b')
            ->andWhere('b.title LIKE :title')
            ->setParameter('title', '%'.$title.'%')
            ->orderBy('b.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findPublishedAfter(\DateTimeInterface $date): array{
        return $this->createQueryBuilder('b')
            ->andWhere('b.publishAt >= :date')
            ->setParameter('date', $date)
            ->orderBy('b.publishAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }

    public function findByCategory(array $categoryName): array{
        return $this->createQueryBuilder('b')
            ->innerJoin('b.categories', 'c')
            ->andWhere('c.name IN (:categoryName)')
            ->setParameter('categoryName', $categoryName)
            ->groupBy('b.id')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findBookListDto(): ?array
    {
        return $this->createQueryBuilder('b')
            ->select(
                'NEW App\DTO\BookListDto(
                    b.id,
                    b.title,
                    b.author,
                    b.publishAt
                )'
            )
            ->getQuery()
            ->getResult();
    }

    public function countBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countReservedBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(DISTINCT b.id)')
            ->innerJoin('b.user', 'u')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countReservations(): int{
        return (int) $this->createQueryBuilder('b')
        ->select('COUNT(u.id)')
        ->innerJoin('b.user', 'u')
        ->getQuery()
        ->getSingleScalarResult();
    }

    public function countUnreservedBooks(): int{
        return (int) $this->createQueryBuilder('b')
        ->select('COUNT(DISTINCT b.id)')
        ->leftJoin('b.user', 'u')
        ->andWhere('u.id IS NULL')
        ->getQuery()
        ->getSingleScalarResult();
    }

    public function countBooksByCategory(): array
    {
        return $this->createQueryBuilder('b')
            ->select('c.name AS category')
            ->addSelect('COUNT(b.id) AS total')
            ->innerJoin('b.categories', 'c')
            // TODO : regrouper par identifiant et nom de catégorie
            ->groupBy('c.id')
            ->addGroupBy('category')
            // TODO : trier par total décroissant, puis par nom croissant
            ->orderBy('total', 'DESC')
            ->addOrderBy('category', 'ASC')
            ->getQuery()
            ->getScalarResult();
    }

    public function findTopReservedBooks(int $limit = 5): array{
        return $this->createQueryBuilder('b')
            ->select('b.id')
            ->addSelect('b.title')
            ->addSelect('COUNT(b.id) AS total')
            ->innerJoin('b.user', 'u')
            ->groupBy('b.id')
            ->addGroupBy('b.title')
            ->orderBy('total', 'DESC')
            ->addOrderBy('b.id', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getScalarResult();
    }
}
