<?php

namespace App\Repository;

use App\Entity\TentativesUtilisateurs;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TentativesUtilisateurs>
 *
 * @method TentativesUtilisateurs|null find($id, $lockMode = null, $lockVersion = null)
 * @method TentativesUtilisateurs|null findOneBy(array $criteria, array $orderBy = null)
 * @method TentativesUtilisateurs[]    findAll()
 * @method TentativesUtilisateurs[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TentativesUtilisateursRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TentativesUtilisateurs::class);
    }

//    /**
//     * @return TentativesUtilisateurs[] Returns an array of TentativesUtilisateurs objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?TentativesUtilisateurs
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
