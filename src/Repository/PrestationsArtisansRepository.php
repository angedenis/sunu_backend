<?php

namespace App\Repository;

use App\Entity\PrestationsArtisans;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PrestationsArtisans>
 *
 * @method PrestationsArtisans|null find($id, $lockMode = null, $lockVersion = null)
 * @method PrestationsArtisans|null findOneBy(array $criteria, array $orderBy = null)
 * @method PrestationsArtisans[]    findAll()
 * @method PrestationsArtisans[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PrestationsArtisansRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrestationsArtisans::class);
    }

//    /**
//     * @return PrestationsArtisans[] Returns an array of PrestationsArtisans objects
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

//    public function findOneBySomeField($value): ?PrestationsArtisans
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
