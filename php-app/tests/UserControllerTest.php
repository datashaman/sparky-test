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

    public function testStoreRejectsMissingEmail(): void
    {
        $response = $this->controller->store([
            'name' => 'Test',
        ]);

        $this->assertEquals(422, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertContains('Email is required', $body['errors']);
    }

    public function testStoreRejectsNullEmail(): void
    {
        $response = $this->controller->store([
            'name' => 'Test',
            'email' => null,
        ]);

        $this->assertEquals(422, $response['status']);

        $body = json_decode($response['body'], true);
        $this->assertContains('Email is required', $body['errors']);
    }
}
