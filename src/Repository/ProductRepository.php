<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * @return Product[]
     */
    public function findForCatalog(?int $collectionId = null, bool $topOnly = false): array
    {
        $qb = $this->createQueryBuilder('p')
            ->innerJoin('p.category', 'c')
            ->addSelect('c')
            ->orderBy('p.id', 'DESC');

        if (null !== $collectionId) {
            $qb->andWhere('c.id = :collectionId')
                ->setParameter('collectionId', $collectionId);
        }

        if ($topOnly) {
            $qb->andWhere('p.isTop = :isTop')
                ->setParameter('isTop', true);
        }

        return $qb->getQuery()->getResult();
    }
}
