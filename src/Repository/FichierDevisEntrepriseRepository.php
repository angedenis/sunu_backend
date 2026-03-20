<?php

namespace App\Repository;

use App\Entity\FichierDevisEntreprise;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FichierDevisEntreprise>
 *
 * @method FichierDevisEntreprise|null find($id, $lockMode = null, $lockVersion = null)
 * @method FichierDevisEntreprise|null findOneBy(array $criteria, array $orderBy = null)
 * @method FichierDevisEntreprise[]    findAll()
 * @method FichierDevisEntreprise[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class FichierDevisEntrepriseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FichierDevisEntreprise::class);
    }

//    /**
//     * @return FichierDevisEntreprise[] Returns an array of FichierDevisEntreprise objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('f.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?FichierDevisEntreprise
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
