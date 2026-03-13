<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Post;
use App\Controller\PostLikeController;
use App\Repository\PostLikeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PostLikeRepository::class)]
#[ORM\Table(name: 'post_like')]
#[ORM\UniqueConstraint(name: 'unique_like_user_post', columns: ['user_id', 'post_id'])]
#[ApiResource(
    operations: [
        new Post(
            uriTemplate: '/posts/{id}/like',
            controller: PostLikeController::class,
            security: "is_granted('ROLE_USER')",
            output: false,
            read: false,
            deserialize: false,
            name: 'post_like',
        ),
        new Delete(
            uriTemplate: '/posts/{id}/unlike',
            controller: PostLikeController::class,
            security: "is_granted('ROLE_USER')",
            output: false,
            read: false,
            deserialize: false,
            name: 'post_unlike',
        ),
    ]
)]
class PostLike
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Posts::class, inversedBy: 'likes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Posts $post = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'postLikes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPost(): ?Posts
    {
        return $this->post;
    }

    public function setPost(?Posts $post): static
    {
        $this->post = $post;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
