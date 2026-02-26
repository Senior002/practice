<?php

namespace App\Tests\Api;

final class CommentsApiTest extends BaseApiTestCase
{
    public function testCreateGetPatchDeleteComment(): void
    {
        $ctx = $this->createAuthContext();
        $postIri = $this->createPost($ctx['token'], $ctx['userIri']);
        $commentIri = $this->createComment($ctx['token'], $postIri);


        $get = static::createClient()->request('GET', $commentIri, [
            'headers' => $this->headers($ctx['token']),
        ]);
        $this->assertResponseIsSuccessful();

        $patch = static::createClient()->request('PATCH', $commentIri, [
            'headers' => $this->headers($ctx['token'], 'application/merge-patch+json'),
            'json' => [
                'text' => 'Updated comment '.uniqid(),
            ],
        ]);
        $this->assertResponseIsSuccessful();

        $del = static::createClient()->request('DELETE', $commentIri, [
            'headers' => $this->headers($ctx['token']),
        ]);
        $this->assertResponseStatusCodeSame(204);
    }
}
