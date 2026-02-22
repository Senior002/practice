<?php

namespace App\Controller;

use App\Entity\Posts;
use App\Entity\User;
use App\Repository\PostLikeRepository;
use App\Services\PostLikeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class PostLikeController extends AbstractController
{
    public function __construct(
        private PostLikeService $service,
        private PostLikeRepository $repo,
    ) {}

    #[Route('/api/posts/{id}/like', name: 'post_like', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function like(Posts $post): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $this->service->like($post, $user);

        return $this->json([
            'status' => 'liked',
            'likesCount' => $this->repo->countForPost($post),
            'isLikedByMe' => true,
        ]);
    }

    #[Route('/api/posts/{id}/unlike', name: 'post_unlike', methods: ['DELETE'])]
    #[IsGranted('ROLE_USER')]
    public function unlike(Posts $post): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $this->service->unlike($post, $user);

        return $this->json([
            'status' => 'unliked',
            'likesCount' => $this->repo->countForPost($post),
            'isLikedByMe' => false,
        ]);
    }
}
