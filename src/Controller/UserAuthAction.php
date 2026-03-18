<?php

declare(strict_types=1);

namespace App\Controller;

use App\Component\User\Dtos\LoginRequestDto;
use App\Component\User\Exceptions\AuthException;
use App\Component\User\TokensCreator;
use App\Controller\Base\AbstractController;
use App\Repository\UserRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Exception\JWTEncodeFailureException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserAuthAction extends AbstractController
{
    /**
     * @throws JWTEncodeFailureException
     */
    public function __invoke(
        LoginRequestDto $data,
        UserRepository $userRepository,
        UserPasswordHasherInterface $passwordEncoder,
        TokensCreator $tokensCreator
    ): Response {
        $login = trim((string) $data->login);
        $password = (string) $data->password;

        if ($login === '' || $password === '') {
            $this->throwInvalidCredentials();
        }

        if (str_contains($login, '@')) {
            $user = $userRepository->findOneByEmail($login);
        } else {
            $user = $userRepository->findOneBy(['username' => $login]);
        }

        if ($user === null) {
            $this->throwInvalidCredentials();
        }

        if (!$passwordEncoder->isPasswordValid($user, $password)) {
            $this->throwInvalidCredentials();
        }

        return $this->responseNormalized($tokensCreator->create($user));
    }

    /**
     * @throws AuthException
     */
    private function throwInvalidCredentials(): void
    {
        throw new AuthException('Invalid credentials');
    }
}
