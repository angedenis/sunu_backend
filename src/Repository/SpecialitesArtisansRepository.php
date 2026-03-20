<?php

namespace App\Repository;

use App\Entity\SpecialitesArtisans;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SpecialitesArtisans>
 *
 * @method SpecialitesArtisans|null find($id, $lockMode = null, $lockVersion = null)
 * @method SpecialitesArtisans|null findOneBy(array $criteria, array $orderBy = null)
 * @method SpecialitesArtisans[]    findAll()
 * @method SpecialitesArtisans[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SpecialitesArtisansRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SpecialitesArtisans::class);
    }

//    /**
//     * @return SpecialitesArtisans[] Returns an array of SpecialitesArtisans objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?SpecialitesArtisans
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
