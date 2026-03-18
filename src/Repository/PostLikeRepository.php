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
            'post' => $post,
        ]);
    }

    public function isLikedByUser(User $user, Posts $post): bool
    {
        $count = (int) $this->createQueryBuilder('pl')
            ->select('COUNT(pl.id)')
            ->andWhere('pl.user = :user')
            ->andWhere('pl.post = :post')
            ->setParameter('user', $user)
            ->setParameter('post', $post)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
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

    /**
     * @param Posts[] $posts
     * @return int[]
     */
    public function findLikedPostIdsByUserAndPosts(User $user, array $posts): array
    {
        if ($posts === []) {
            return [];
        }

        $postIds = array_map(
            static fn (Posts $post) => $post->getId(),
            array_filter($posts, static fn ($post) => $post instanceof Posts && $post->getId() !== null)
        );

        if ($postIds === []) {
            return [];
        }

        $rows = $this->createQueryBuilder('pl')
            ->select('IDENTITY(pl.post) AS postId')
            ->andWhere('pl.user = :user')
            ->andWhere('pl.post IN (:postIds)')
            ->setParameter('user', $user)
            ->setParameter('postIds', $postIds)
            ->getQuery()
            ->getArrayResult();

        return array_map(static fn (array $row) => (int) $row['postId'], $rows);
    }
}
