<?php

namespace App\Repository;

use App\Entity\Espace;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Espace|null find($id, $lockMode = null, $lockVersion = null)
 * @method Espace|null findOneBy(array $criteria, array $orderBy = null)
 * @method Espace[]    findAll()
 * @method Espace[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EspaceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Espace::class);
    }

    // /**
    //  * @return Espace[] Returns an array of Espace objects
    //  */
    
    public function EspacesParAgence($id)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.agence = :val')
            ->setParameter('val', $id)
            ->orderBy('e.id', 'ASC')
            //->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }

    /*
    public function findOneBySomeField($value): ?Espace
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    

    public function EspacesParAgence2($id)
    {
        $qb = $this->createQueryBuilder('a');
        $qb ->innerJoin ('a.agence', 'c')
            ->addSelect('c');
        $qb ->where('a.id = :idagence')
            ->setParameter('idagence', $id);
            //->orderBy('a.id', 'ASC')
            //->setMaxResults(10)
        return $qb ->getQuery()
                   ->getResult();
    }*/

}
