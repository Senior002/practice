<?php

namespace App\Repository;

use App\Entity\Posts;
use App\Entity\PostLike;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PostLikeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PostLike::class);
    }

    public function findOneByUserAndPost(User $user, Posts $post): ?PostLike
    {
        return $this->findOneBy([
            'user' => $user,
            'post' => $post
        ]);
    }

    public function isLikedByUser(User $user, Posts $post): bool
    {
        return (bool) $this->createQueryBuilder('pl')
        ->select('1')
        ->andWhere('pl.user = :user')
        ->andWhere('pl.post = :post')
        ->setParameter('user', $user)
        ->setParameter('post', $post)
        ->getQuery()
        ->getOneOrNullResult();
    }

    public function countForPost(Posts $post): int
    {
        return (int) $this->createQueryBuilder('pl')
            ->select('COUNT(pl.id)')
            ->andWhere('pl.post = :post')
            ->setParameter('post', $post)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
