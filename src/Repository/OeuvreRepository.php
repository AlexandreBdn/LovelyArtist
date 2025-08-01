<?php

namespace App\Repository;

use App\Entity\Oeuvre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

class OeuvreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Oeuvre::class);
    }

   public function findTopOeuvresOfToday(): array
    {
        $today = new \DateTimeImmutable('today');
        $tomorrow = $today->modify('+1 day');

        $qb = $this->createQueryBuilder('o')
            ->leftJoin('o.likes', 'l', 'WITH', 'l.createdAt >= :today AND l.createdAt < :tomorrow')
            ->addSelect('COUNT(l.id) AS HIDDEN nbLikes')
            ->setParameter('today', $today)
            ->setParameter('tomorrow', $tomorrow)
            ->groupBy('o.id')
            ->orderBy('nbLikes', 'DESC')
            ->setMaxResults(3);


    return $qb->getQuery()->getResult();
}


public function countMisesEnAvant(): int
{
    return $this->createQueryBuilder('o')
        ->select('COUNT(o.id)')
        ->where('o.isMiseEnAvant = true')
        ->getQuery()
        ->getSingleScalarResult();
}

public function findMisesEnAvantPaginated(int $page, int $limit): array
{
    return $this->createQueryBuilder('o')
        ->where('o.isMiseEnAvant = true')
        ->setFirstResult(($page - 1) * $limit)
        ->setMaxResults($limit)
        ->getQuery()
        ->getResult();
}
}