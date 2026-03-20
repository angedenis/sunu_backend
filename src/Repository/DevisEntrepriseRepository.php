<?php

namespace App\Repository;

use App\Entity\DevisEntreprise;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DevisEntreprise>
 *
 * @method DevisEntreprise|null find($id, $lockMode = null, $lockVersion = null)
 * @method DevisEntreprise|null findOneBy(array $criteria, array $orderBy = null)
 * @method DevisEntreprise[]    findAll()
 * @method DevisEntreprise[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class DevisEntrepriseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DevisEntreprise::class);
    }

//    /**
//     * @return DevisEntreprise[] Returns an array of DevisEntreprise objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?DevisEntreprise
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
