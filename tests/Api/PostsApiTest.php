<?php

namespace App\Tests\Api;

final class PostsApiTest extends BaseApiTestCase
{
    public function testDocs(): void
    {
        $ctx = $this->createAuthContext();

        $response = static::createClient()->request('GET', '/api/docs', [
            'headers' => [
                'Accept' => 'text/html',
                'Authorization' => 'Bearer '.$ctx['token'],
            ],
        ]);

        $this->assertResponseIsSuccessful();
    }

    public function testCreatePatchDeletePost(): void
    {
        $ctx = $this->createAuthContext();

        $postIri = $this->createPost($ctx['token'], $ctx['userIri']);

        $patch = static::createClient()->request('PATCH', $postIri, [
            'headers' => $this->headers($ctx['token'], 'application/merge-patch+json'),
            'json' => [
                'text' => 'Updated text '.uniqid(),
            ],
        ]);

        $this->assertResponseIsSuccessful();

        $del = static::createClient()->request('DELETE', $postIri, [
            'headers' => $this->headers($ctx['token']),
        ]);

        $this->assertResponseStatusCodeSame(204);
    }
}
