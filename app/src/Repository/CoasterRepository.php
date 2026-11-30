<?php

namespace App\Repository;

use App\Entity\Coaster;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * @extends ServiceEntityRepository<Coaster>
 */
class CoasterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private readonly Security $security)
    {
        parent::__construct($registry, Coaster::class);
    }

    /**
     * @return Coaster[]
     */
    public function findFiltered(): array
    {
        $qb = $this->createQueryBuilder('c')
            ->orderBy('c.id', 'ASC');

        if (!$this->security->isGranted('ROLE_ADMIN')) {
            $user = $this->security->getUser();

            if ($user !== null) {
                $qb->andWhere('c.published = true OR c.author = :author')
                    ->setParameter('author', $user);
            } else {
                $qb->andWhere('c.published = true');
            }
        }

        return $qb->getQuery()->getResult();
    }


    //    /**
    //     * @return Coaster[] Returns an array of Coaster objects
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

    //    public function findOneBySomeField($value): ?Coaster
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
