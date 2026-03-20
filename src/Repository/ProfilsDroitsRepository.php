<?php

namespace App\Repository;

use App\Entity\ProfilsDroits;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProfilsDroits>
 *
 * @method ProfilsDroits|null find($id, $lockMode = null, $lockVersion = null)
 * @method ProfilsDroits|null findOneBy(array $criteria, array $orderBy = null)
 * @method ProfilsDroits[]    findAll()
 * @method ProfilsDroits[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProfilsDroitsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProfilsDroits::class);
    }

//    /**
//     * @return ProfilsDroits[] Returns an array of ProfilsDroits objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?ProfilsDroits
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
