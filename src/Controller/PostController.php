<?php

namespace App\Controller;

use App\Entity\MediaObject;
use App\Entity\Posts;
use App\Entity\User;
use App\Repository\PostLikeRepository;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class PostController extends AbstractController
{
    #[Route('/api/v1/posts', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(
        Request $request,
        EntityManagerInterface $em,
    ): JsonResponse {
        /** @var User $user */
        $user = $this->getUser();

        $payload = $request->toArray();

        $post = new Posts();
        $post->setUser($user);
        $post->setText($payload['text'] ?? null);

        if (!empty($payload['mediaId'])) {
            $media = $em->getRepository(MediaObject::class)->find((int) $payload['mediaId']);
            if (!$media) {
                return $this->json(['error' => 'Media not found'], 422);
            }
            $post->setMedia($media);
        }

        if (($post->getText() === null || trim($post->getText()) === '') && $post->getMedia() === null) {
            return $this->json(['error' => 'Text or media is required'], 422);
        }

        $em->persist($post);
        $em->flush();

        return $this->json([
            'id' => $post->getId(),
            'text' => $post->getText(),
            'mediaId' => $post->getMedia()?->getId(),
            'createdAt' => $post->getCreatedAt()->format(DATE_ATOM),
        ], 201);
    }

    #[Route('/api/v1/posts', methods: ['GET'])]
    public function feed(
        Request $request,
        PostRepository $postRepository,
        PostLikeRepository $likeRepository,
    ): JsonResponse {
        $limit = max(1, min(50, (int) $request->query->get('limit', 20)));
        $offset = max(0, (int) $request->query->get('offset', 0));

        $posts = $postRepository->findFeed($limit, $offset);

        $me = $this->getUser();
        $result = [];

        foreach ($posts as $post) {
            /** @var Posts $post */
            $isLikedByMe = false;

            if ($me instanceof User) {
                $isLikedByMe = $likeRepository->isLikedByUser($me, $post);
            }

            $result[] = [
                'id' => $post->getId(),
                'text' => $post->getText(),
                'mediaId' => $post->getMedia()?->getId(),
                'authorId' => $post->getUser()?->getId(),
                'createdAt' => $post->getCreatedAt()->format(DATE_ATOM),
                'likesCount' => $likeRepository->countForPost($post),
                'isLikedByMe' => $isLikedByMe,
            ];
        }

        return $this->json([
            'items' => $result,
            'limit' => $limit,
            'offset' => $offset,
        ]);
    }

    #[Route('/api/v1/posts/{id}', methods: ['GET'])]
    public function show(
        int $id,
        PostRepository $postRepository,
        PostLikeRepository $likeRepository,
    ): JsonResponse {
        $post = $postRepository->findOneActive($id);

        if (!$post) {
            return $this->json(['error' => 'Post not found'], 404);
        }

        $me = $this->getUser();
        $isLikedByMe = false;

        if ($me instanceof User) {
            $isLikedByMe = $likeRepository->isLikedByUser($me, $post);
        }

        return $this->json([
            'id' => $post->getId(),
            'text' => $post->getText(),
            'mediaId' => $post->getMedia()?->getId(),
            'authorId' => $post->getUser()?->getId(),
            'createdAt' => $post->getCreatedAt()->format(DATE_ATOM),
            'likesCount' => $likeRepository->countForPost($post),
            'isLikedByMe' => $isLikedByMe,
        ]);
    }
}
