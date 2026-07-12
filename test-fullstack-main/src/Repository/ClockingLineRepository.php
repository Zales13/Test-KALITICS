<?php

declare(strict_types = 1);

namespace App\Repository;

use App\Entity\ClockingLine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClockingLine>
 *
 * @method ClockingLine|null find($id, $lockMode = null, $lockVersion = null)
 * @method ClockingLine|null findOneBy(array $criteria, array $orderBy = null)
 * @method ClockingLine[]    findAll()
 * @method ClockingLine[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ClockingLineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClockingLine::class);
    }

    /**
     *
     * @return ClockingLine[]
     */
    public function findAllWithRelations() : array
    {
        return $this->createQueryBuilder('line')
            ->addSelect('clocking', 'clockingUser', 'clockingProject')
            ->innerJoin('line.clocking', 'clocking')
            ->innerJoin('clocking.clockingUser', 'clockingUser')
            ->innerJoin('line.clockingProject', 'clockingProject')
            ->orderBy('clocking.date', 'DESC')
            ->addOrderBy('line.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
