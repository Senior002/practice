<?php

namespace App\Services;

use App\Entity\Posts;
use App\Entity\PostLike;
use App\Entity\User;
use App\Repository\PostLikeRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

class PostLikeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private PostLikeRepository $repo,
    ) {}

    public function like(Posts $post, User $user): void
    {
        if ($this->repo->isLikedByUser($user, $post)) {
            return;
        }

        $like = new PostLike();
        $like->setPost($post);
        $like->setUser($user);

        try {
            $this->em->persist($like);
            $this->em->flush();
        } catch (UniqueConstraintViolationException) {
        }
    }

    public function unlike(Posts $post, User $user): void
    {
        $like = $this->repo->findOneByUserAndPost($user, $post);

        if (!$like) {
            return;
        }

        $this->em->remove($like);
        $this->em->flush();
    }
}
