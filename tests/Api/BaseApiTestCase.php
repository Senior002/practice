<?php

namespace App\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

abstract class BaseApiTestCase extends ApiTestCase
{
    protected static ?bool $alwaysBootKernel = false;

    protected function headers(?string $token = null, string $contentType = 'application/ld+json'): array
    {
        $headers = [
            'Accept' => 'application/ld+json',
            'Content-Type' => $contentType,
        ];

        if ($token) {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        return $headers;
    }

    protected function createUser(string $email, string $password): string
    {
        $response = static::createClient()->request('POST', '/api/users', [
            'headers' => $this->headers(),
            'json' => [
                'email' => $email,
                'password' => $password,
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);

        $data = $response->toArray(false);
        self::assertArrayHasKey('@id', $data, 'User create response ichida @id (IRI) yo‘q');

        return $data['@id'];
    }

    protected function loginAndGetToken(string $email, string $password): string
    {
        $response = static::createClient()->request('POST', '/api/users/auth', [
            'headers' => [
                'Accept' => 'application/ld+json',
                'Content-Type' => 'application/ld+json',
            ],
            'json' => [
                'email' => $email,
                'password' => $password,
            ],
        ]);

        $this->assertResponseIsSuccessful();

        $data = $response->toArray(false);
        $token = $data['accessToken'] ?? null;

        self::assertNotEmpty(
            $token,
            'Auth response ichida accessToken topilmadi.'
        );

        return $token;
    }

    protected function createAuthContext(): array
    {
    $email = 'user@example.com';
    $password = 'string';

    $token = $this->loginAndGetToken($email, $password);
    $userIri = '/api/users/1';

    return [
        'email' => $email,
        'password' => $password,
        'userIri' => $userIri,
        'token' => $token,
    ];
    }

    protected function createPost(string $token, string $userIri, ?string $mediaIri = null): string
    {
        $payload = [
            'text' => 'Post text '.uniqid(),
            'user' => $userIri,
        ];

        if ($mediaIri) {
            $payload['media'] = $mediaIri;
        }

        $response = static::createClient()->request('POST', '/api/posts', [
            'headers' => $this->headers($token),
            'json' => $payload,
        ]);

        $code = $response->getStatusCode();
        if (\in_array($code, [401, 403], true)) {
            $this->fail('POST /api/posts ('.$code.').');
        }
        if ($code === 422) {
            $this->fail('POST /api/posts 422.');
        }

        $this->assertResponseStatusCodeSame(201);

        $data = $response->toArray(false);
        self::assertArrayHasKey('@id', $data);

        return $data['@id'];
    }

    protected function createComment(string $token, string $postIri): string
    {
        $response = static::createClient()->request('POST', '/api/comments', [
            'headers' => $this->headers($token),
            'json' => [
                'post' => $postIri,
                'text' => 'Comment '.uniqid(),
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);

        $data = $response->toArray(false);
        self::assertArrayHasKey('@id', $data);

        return $data['@id'];
    }

    protected function createPostLike(string $token, string $postIri, string $userIri): string
    {
        $response = static::createClient()->request('POST', '/api/post_likes', [
            'headers' => $this->headers($token),
            'json' => [
                'post' => $postIri,
                'user' => $userIri,
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);

        $data = $response->toArray(false);
        self::assertArrayHasKey('@id', $data);

        return $data['@id'];
    }
}
