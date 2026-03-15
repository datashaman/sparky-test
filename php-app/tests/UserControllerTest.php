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

        // data contains all 3 users (default per_page=10)
        $this->assertCount(3, $body['data']);

        // meta is present with correct default values
        $this->assertArrayHasKey('meta', $body);
        $this->assertEquals(1,  $body['meta']['page']);
        $this->assertEquals(10, $body['meta']['per_page']);
        $this->assertEquals(3,  $body['meta']['total']);
        $this->assertEquals(1,  $body['meta']['total_pages']);
    }

    public function testIndexPaginationWithPerPage1(): void
    {
        $response = $this->controller->index(['per_page' => 1]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);

        // Only 1 user returned on the first page
        $this->assertCount(1, $body['data']);

        $this->assertEquals(1, $body['meta']['page']);
        $this->assertEquals(1, $body['meta']['per_page']);
        $this->assertEquals(3, $body['meta']['total']);
        $this->assertEquals(3, $body['meta']['total_pages']);
    }

    public function testIndexPaginationPage2(): void
    {
        $response = $this->controller->index(['page' => 2, 'per_page' => 1]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);

        // Page 2 with per_page=1 should return Bob (user id=2)
        $this->assertCount(1, $body['data']);
        $this->assertEquals('Bob', $body['data'][0]['name']);

        $this->assertEquals(2, $body['meta']['page']);
        $this->assertEquals(1, $body['meta']['per_page']);
        $this->assertEquals(3, $body['meta']['total']);
        $this->assertEquals(3, $body['meta']['total_pages']);
    }

    public function testIndexPaginationBeyondLastPage(): void
    {
        $response = $this->controller->index(['page' => 100]);

        // Status must still be 200 (not an error)
        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);

        // data is an empty array, not an error
        $this->assertIsArray($body['data']);
        $this->assertCount(0, $body['data']);

        // meta reflects the requested page and correct totals
        $this->assertEquals(100, $body['meta']['page']);
        $this->assertEquals(10,  $body['meta']['per_page']);
        $this->assertEquals(3,   $body['meta']['total']);
        $this->assertEquals(1,   $body['meta']['total_pages']);
    }

    public function testIndexPaginationInvalidParams(): void
    {
        // page=-1 and per_page=0 should both be clamped to their minimums (1)
        $response = $this->controller->index(['page' => -1, 'per_page' => 0]);

        $this->assertEquals(200, $response['status']);

        $body = json_decode($response['body'], true);

        // Defaults applied: page=1, per_page=1 (minimum enforced)
        $this->assertEquals(1, $body['meta']['page']);
        $this->assertEquals(1, $body['meta']['per_page']);
        $this->assertEquals(3, $body['meta']['total']);

        // All 3 users would produce 3 total_pages at per_page=1
        $this->assertEquals(3, $body['meta']['total_pages']);

        // First page with per_page=1 returns exactly 1 user
        $this->assertCount(1, $body['data']);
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
