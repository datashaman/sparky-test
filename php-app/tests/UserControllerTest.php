<?php

namespace Tests;

use App\Controllers\UserController;
use PHPUnit\Framework\TestCase;

class UserControllerTest extends TestCase
{
    private UserController $controller;

    protected function setUp(): void
    {
        $this->controller = new UserController();
    }

    public function testIndexReturnsAllUsers(): void
    {
        $response = $this->controller->index();

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertCount(3, $body['data']);
        $this->assertEquals(1, $body['meta']['page']);
        $this->assertEquals(10, $body['meta']['per_page']);
        $this->assertEquals(3, $body['meta']['total']);
        $this->assertEquals(1, $body['meta']['total_pages']);
    }

    public function testIndexWithCustomPagination(): void
    {
        $response = $this->controller->index(['page' => 1, 'per_page' => 2]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertCount(2, $body['data']);
        $this->assertEquals(3, $body['meta']['total']);
        $this->assertEquals(2, $body['meta']['total_pages']);
    }

    public function testIndexSecondPage(): void
    {
        $response = $this->controller->index(['page' => 2, 'per_page' => 2]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertCount(1, $body['data']);
        $this->assertEquals(2, $body['meta']['page']);
    }

    public function testIndexBeyondLastPageReturnsEmptyData(): void
    {
        $response = $this->controller->index(['page' => 100, 'per_page' => 10]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertSame([], $body['data']);
    }

    public function testIndexWithInvalidParamsUsesDefaults(): void
    {
        $response = $this->controller->index(['page' => -5, 'per_page' => 0]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertEquals(1, $body['meta']['page']);
        $this->assertEquals(1, $body['meta']['per_page']);
    }

    public function testShowReturnsUser(): void
    {
        $response = $this->controller->show(1);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertEquals('Alice', $body['data']['name']);
    }

    public function testShowReturns404ForMissingUser(): void
    {
        $response = $this->controller->show(999);

        $this->assertEquals(404, $response['status']);
    }

    public function testStoreCreatesUser(): void
    {
        $response = $this->controller->store([
            'name' => 'Dave',
            'email' => 'Dave@Example.com',
        ]);

        $this->assertEquals(201, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertEquals('dave@example.com', $body['data']['email']);
    }

    public function testStoreRejectsEmptyName(): void
    {
        $response = $this->controller->store([
            'name' => '',
            'email' => 'test@example.com',
        ]);

        $this->assertEquals(422, $response['status']);
    }
}
