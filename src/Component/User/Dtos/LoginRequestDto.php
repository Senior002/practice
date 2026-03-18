<?php

namespace App\Component\User\Dtos;

use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class LoginRequestDto
{
    #[Assert\NotBlank]
    #[Groups(['user:auth:write'])]
    public ?string $login = null; // username yoki email bn kiroraman

    #[Assert\NotBlank]
    #[Groups(['user:auth:write'])]
    public ?string $password = null;
}
