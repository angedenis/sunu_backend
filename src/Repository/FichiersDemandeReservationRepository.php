<?php

namespace App\Repository;

use App\Entity\FichiersDemandeReservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FichiersDemandeReservation>
 *
 * @method FichiersDemandeReservation|null find($id, $lockMode = null, $lockVersion = null)
 * @method FichiersDemandeReservation|null findOneBy(array $criteria, array $orderBy = null)
 * @method FichiersDemandeReservation[]    findAll()
 * @method FichiersDemandeReservation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FichiersDemandeReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FichiersDemandeReservation::class);
    }

//    /**
//     * @return FichiersDemandeReservation[] Returns an array of FichiersDemandeReservation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('f.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?FichiersDemandeReservation
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
