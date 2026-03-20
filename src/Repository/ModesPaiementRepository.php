<?php

namespace App\Repository;

use App\Entity\ModesPaiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ModesPaiement>
 *
 * @method ModesPaiement|null find($id, $lockMode = null, $lockVersion = null)
 * @method ModesPaiement|null findOneBy(array $criteria, array $orderBy = null)
 * @method ModesPaiement[]    findAll()
 * @method ModesPaiement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ModesPaiementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModesPaiement::class);
    }

//    /**
//     * @return ModesPaiement[] Returns an array of ModesPaiement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?ModesPaiement
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
