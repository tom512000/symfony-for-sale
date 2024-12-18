<?php

namespace App\Repository;

use App\Entity\Advertisement;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Advertisement>
 */
class AdvertisementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Advertisement::class);
    }

    public function queryAllOrderedByDate(?string $query): Query
    {
        return $this->createQueryBuilder('c')
            ->orWhere('c.title LIKE :query')
            ->orWhere('c.description LIKE :query')
            ->orderBy('c.createdAt', 'DESC')
            ->setParameter('query', '%'.$query.'%')
            ->getQuery();
    }

    public function findAllOrderedByDateWithCategory(): mixed
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.Category', 'c')
            ->addSelect('c')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function queryAllAdByCategory(Category $category): Query
    {
        return $this->createQueryBuilder('a')
            ->innerJoin('a.Category', 'c')
            ->andWhere('c.id = :id')
            ->setParameter('id', $category->getId())
            ->getQuery();
    }

    public function findOneByIdWithCategory(int $id): ?Advertisement
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.Category', 'c')
            ->addSelect('c')
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
