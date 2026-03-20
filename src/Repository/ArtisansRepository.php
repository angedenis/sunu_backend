<?php

namespace App\Repository;

use App\Entity\Artisans;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Artisans>
 *
 * @method Artisans|null find($id, $lockMode = null, $lockVersion = null)
 * @method Artisans|null findOneBy(array $criteria, array $orderBy = null)
 * @method Artisans[]    findAll()
 * @method Artisans[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ArtisansRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Artisans::class);
    }

//    /**
//     * @return Artisans[] Returns an array of Artisans objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Artisans
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
