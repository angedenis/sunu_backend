<?php

namespace App\Repository;

use App\Entity\BesoinsEntreprise;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BesoinsEntreprise>
 *
 * @method BesoinsEntreprise|null find($id, $lockMode = null, $lockVersion = null)
 * @method BesoinsEntreprise|null findOneBy(array $criteria, array $orderBy = null)
 * @method BesoinsEntreprise[]    findAll()
 * @method BesoinsEntreprise[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BesoinsEntrepriseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BesoinsEntreprise::class);
    }

//    /**
//     * @return BesoinsEntreprise[] Returns an array of BesoinsEntreprise objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?BesoinsEntreprise
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
