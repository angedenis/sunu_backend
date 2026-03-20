<?php

namespace App\Repository;

use App\Entity\CategoriesPrestations;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CategoriesPrestations>
 *
 * @method CategoriesPrestations|null find($id, $lockMode = null, $lockVersion = null)
 * @method CategoriesPrestations|null findOneBy(array $criteria, array $orderBy = null)
 * @method CategoriesPrestations[]    findAll()
 * @method CategoriesPrestations[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CategoriesPrestationsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategoriesPrestations::class);
    }

//    /**
//     * @return CategoriesPrestations[] Returns an array of CategoriesPrestations objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?CategoriesPrestations
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
