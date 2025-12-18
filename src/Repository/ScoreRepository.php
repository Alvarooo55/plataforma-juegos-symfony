<?php

namespace App\Repository;

use App\Entity\Score;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ScoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Score::class);
    }

    public function findTopScoresByGame(int $gameId, int $limit = 10): array
    {
        return $this->createQueryBuilder('s')
            ->select('s', 'u')
            ->join('s.user', 'u')
            ->where('s.game = :gameId')
            ->setParameter('gameId', $gameId)
            ->orderBy('s.points', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findUserScoreForGame(int $userId, int $gameId): ?Score
    {
        return $this->createQueryBuilder('s')
            ->where('s.user = :userId')
            ->andWhere('s.game = :gameId')
            ->setParameter('userId', $userId)
            ->setParameter('gameId', $gameId)
            ->orderBy('s.points', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
