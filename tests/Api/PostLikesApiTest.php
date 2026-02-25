<?php

namespace App\Tests\Api;

final class PostLikesApiTest extends BaseApiTestCase
{
    public function testCreateGetDeletePostLike(): void
    {
        $ctx = $this->createAuthContext();
        $postIri = $this->createPost($ctx['token'], $ctx['userIri']);

        $likeIri = $this->createPostLike($ctx['token'], $postIri, $ctx['userIri']);

        $get = static::createClient()->request('GET', $likeIri, [
            'headers' => $this->headers($ctx['token']),
        ]);
        $this->assertResponseIsSuccessful();

        $del = static::createClient()->request('DELETE', $likeIri, [
            'headers' => $this->headers($ctx['token']),
        ]);
        $this->assertResponseStatusCodeSame(204);
    }
}
