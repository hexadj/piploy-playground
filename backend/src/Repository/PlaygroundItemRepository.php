<?php

namespace App\Repository;

use App\Entity\PlaygroundItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PlaygroundItem>
 */
class PlaygroundItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PlaygroundItem::class);
    }

    /**
     * @return list<PlaygroundItem>
     */
    public function findAllForPlayground(): array
    {
        return $this->createQueryBuilder('item')
            ->orderBy('item.updatedAt', 'DESC')
            ->addOrderBy('item.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countActiveItems(): int
    {
        return (int) $this->createQueryBuilder('item')
            ->select('COUNT(item.id)')
            ->where('item.isActive = :isActive')
            ->setParameter('isActive', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByStatus(string $status): int
    {
        return (int) $this->createQueryBuilder('item')
            ->select('COUNT(item.id)')
            ->where('item.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function averageScore(): float
    {
        $average = $this->createQueryBuilder('item')
            ->select('AVG(item.score)')
            ->getQuery()
            ->getSingleScalarResult();

        return null === $average ? 0.0 : (float) $average;
    }
}
