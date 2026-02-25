<?php

namespace App\Tests\Api;

final class SmokeTest extends BaseApiTestCase
{
    public function testEntrypoint(): void
    {
        $response = static::createClient()->request('GET', '/api', [
            'headers' => ['Accept' => 'application/ld+json'],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains(['@id' => '/api']);
    }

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
}
