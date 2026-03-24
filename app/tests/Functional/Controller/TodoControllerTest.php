<?php

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class TodoControllerTest extends WebTestCase
{
    private function jsonRequest(string $method, string $uri, array $body = []): array
    {
        $client = static::createClient();
        $client->request(
            $method,
            $uri,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            empty($body) ? '' : json_encode($body)
        );

        $response = $client->getResponse();
        if ($response->getStatusCode() === Response::HTTP_NO_CONTENT) {
            return ['success' => true, 'data' => null, 'error' => null];
        }

        return json_decode($response->getContent(), true);
    }

    public function testGetTodosReturnsEmptyArray(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/todos');

        $response = $client->getResponse();
        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        $this->assertTrue($data['success']);
        $this->assertIsArray($data['data']);
        $this->assertNull($data['error']);
    }

    public function testCreateTodoReturns201(): void
    {
        $response = $this->jsonRequest('POST', '/api/todos', ['title' => '新しいタスク']);

        $this->assertTrue($response['success']);
        $this->assertArrayHasKey('id', $response['data']);
        $this->assertSame('新しいタスク', $response['data']['title']);
        $this->assertFalse($response['data']['completed']);
        $this->assertNull($response['error']);

        $client = static::createClient();
        $client->request('POST', '/api/todos', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['title' => '新しいタスク']));
        $this->assertSame(Response::HTTP_CREATED, $client->getResponse()->getStatusCode());
    }

    public function testCreateTodoWithBlankTitleReturns400(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/todos', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['title' => '']));

        $response = $client->getResponse();
        $this->assertSame(Response::HTTP_BAD_REQUEST, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame('VALIDATION_ERROR', $data['error']['code']);
        $this->assertNotEmpty($data['error']['message']);
    }

    public function testCreateTodoWithTooLongTitleReturns400(): void
    {
        $client = static::createClient();
        $longTitle = str_repeat('あ', 256);
        $client->request('POST', '/api/todos', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['title' => $longTitle]));

        $this->assertSame(Response::HTTP_BAD_REQUEST, $client->getResponse()->getStatusCode());
    }

    public function testToggleTodoNotFoundReturns404(): void
    {
        $client = static::createClient();
        $client->request('PATCH', '/api/todos/99999/toggle', [], [], ['CONTENT_TYPE' => 'application/json']);

        $response = $client->getResponse();
        $this->assertSame(Response::HTTP_NOT_FOUND, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame('NOT_FOUND', $data['error']['code']);
    }

    public function testDeleteTodoNotFoundReturns404(): void
    {
        $client = static::createClient();
        $client->request('DELETE', '/api/todos/99999');

        $response = $client->getResponse();
        $this->assertSame(Response::HTTP_NOT_FOUND, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        $this->assertFalse($data['success']);
        $this->assertSame('NOT_FOUND', $data['error']['code']);
    }

    public function testResponseEnvelopeStructure(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/todos');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('error', $data);
    }
}
