<?php

namespace App\Repository;

use App\Entity\Typeintervention;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Typeintervention>
 *
 * @method Typeintervention|null find($id, $lockMode = null, $lockVersion = null)
 * @method Typeintervention|null findOneBy(array $criteria, array $orderBy = null)
 * @method Typeintervention[]    findAll()
 * @method Typeintervention[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TypeinterventionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Typeintervention::class);
    }

//    /**
//     * @return Typeintervention[] Returns an array of Typeintervention objects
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

//    public function findOneBySomeField($value): ?Typeintervention
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
