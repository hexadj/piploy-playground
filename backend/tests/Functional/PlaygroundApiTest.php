<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PlaygroundApiTest extends WebTestCase
{
    public function testHealthEndpointReturnsOkPayload(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/health');

        self::assertResponseIsSuccessful();
        self::assertStringStartsWith(
            'application/json',
            (string) $client->getResponse()->headers->get('content-type')
        );

        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('ok', $payload['status']);
        self::assertArrayHasKey('timestamp', $payload);
    }

    public function testCreateEndpointReturnsProblemJsonWhenPayloadIsInvalid(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/playground-items',
            server: ['CONTENT_TYPE' => 'application/json'],
            content: json_encode([
                'title' => '',
                'category' => 'unknown',
                'status' => 'unknown',
                'score' => 999,
                'isActive' => 'yes',
            ], JSON_THROW_ON_ERROR)
        );

        self::assertResponseStatusCodeSame(422);
        self::assertStringStartsWith(
            'application/problem+json',
            (string) $client->getResponse()->headers->get('content-type')
        );

        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('Validation failed', $payload['title']);
        self::assertSame(422, $payload['status']);
        self::assertArrayHasKey('errors', $payload);
        self::assertArrayHasKey('title', $payload['errors']);
        self::assertArrayHasKey('category', $payload['errors']);
        self::assertArrayHasKey('status', $payload['errors']);
        self::assertArrayHasKey('score', $payload['errors']);
        self::assertArrayHasKey('isActive', $payload['errors']);
    }
}
