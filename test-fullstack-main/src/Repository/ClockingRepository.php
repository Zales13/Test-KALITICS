<?php

declare(strict_types = 1);

namespace App\Repository;

use App\Entity\Clocking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Clocking>
 *
 * @method Clocking|null find($id, $lockMode = null, $lockVersion = null)
 * @method Clocking|null findOneBy(array $criteria, array $orderBy = null)
 * @method Clocking[]    findAll()
 * @method Clocking[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ClockingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Clocking::class);
    }

    /**
     * Retrouve le pointage existant (s'il y en a un) pour un collaborateur
     * à une date donnée, afin d'y ajouter de nouvelles lignes plutôt que
     * de créer un pointage en double pour le même jour.
     */
    public function findOneByUserAndDate(int $userId, \DateTimeInterface $date) : ?Clocking
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.clockingUser = :userId')
            ->andWhere('c.date = :date')
            ->setParameter('userId', $userId)
            ->setParameter('date', $date, \Doctrine\DBAL\Types\Types::DATE_MUTABLE)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
