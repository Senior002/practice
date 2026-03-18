<?php

namespace App\Controller;

use App\Entity\Posts;
use App\Entity\User;
use App\Repository\PostLikeRepository;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

class PostFeedController extends AbstractController
{
    public function __invoke(
        PostRepository $postRepository,
        PostLikeRepository $postLikeRepository
    ): JsonResponse {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $posts = $postRepository->findFeed($limit, $offset);

        /** @var User|null $user */
        $user = $this->getUser();

        $likedPostIds = [];

        if ($user instanceof User) {
            $likedPostIds = $postLikeRepository->findLikedPostIdsByUserAndPosts($user, $posts);
        }

        $items = array_map(function (Posts $post) use ($likedPostIds) {
            $media = $post->getMedia();
            $postUser = $post->getUser();

            return [
                '@id' => '/api/posts/' . $post->getId(),
                '@type' => 'Posts',
                'id' => $post->getId(),
                'text' => $post->getText(),
                'createdAt' => $post->getCreatedAt()?->format(DATE_ATOM),
                'likesCount' => $post->getLikesCount(),
                'commentsCount' => $post->getCommentsCount(),
                'isLikedByMe' => in_array($post->getId(), $likedPostIds, true),
                'liked' => in_array($post->getId(), $likedPostIds, true),
                'media' => $media ? [
                    '@id' => '/api/media_objects/' . $media->getId(),
                    '@type' => 'https://schema.org/MediaObject',
                    'id' => $media->getId(),
                    'contentUrl' => $media->filePath
                        ? '/media/' . ltrim($media->filePath, '/')
                        : null,
                ] : null,
                'user' => $postUser ? [
                    '@id' => '/api/users/' . $postUser->getId(),
                    '@type' => 'User',
                    'id' => $postUser->getId(),
                    'username' => $postUser->getUsername(),
                ] : null,
            ];
        }, $posts);

        return $this->json([
            'member' => $items,
        ]);
    }
}
