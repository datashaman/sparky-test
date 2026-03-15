<?php

namespace App\Controllers;

use App\Models\User;
use App\Requests\StoreUserRequest;
use App\Services\UserService;

class UserController
{
    private UserService $userService;

    public function __construct(?UserService $userService = null)
    {
        $this->userService = $userService ?? new UserService();
    }

    /**
     * GET /api/users
     *
     * BUG: No pagination — returns all users at once.
     * The agent should add pagination support (page, per_page query params).
     */
    public function index(): array
    {
        $users = $this->userService->all();

        return [
            'status' => 200,
            'body' => json_encode([
                'data' => array_map(fn(User $u) => $u->toArray(), $users),
            ]),
        ];
    }

    /**
     * GET /api/users/:id
     */
    public function show(int $id): array
    {
        $user = $this->userService->find($id);

        if ($user === null) {
            return [
                'status' => 404,
                'body' => json_encode(['error' => 'User not found']),
            ];
        }

        return [
            'status' => 200,
            'body' => json_encode(['data' => $user->toArray()]),
        ];
    }

    /**
     * POST /api/users
     *
     * BUG: Calls strtolower on email without null check.
     * When email is null, this throws a TypeError → 500 response.
     */
    public function store(array $data): array
    {
        $request = new StoreUserRequest($data);
        $errors = $request->validate();

        if (!empty($errors)) {
            return [
                'status' => 422,
                'body' => json_encode(['errors' => $errors]),
            ];
        }

        // BUG: strtolower(null) throws TypeError in PHP 8.1+
        $email = strtolower($data['email']);

        $user = $this->userService->create($data['name'], $email);

        return [
            'status' => 201,
            'body' => json_encode(['data' => $user->toArray()]),
        ];
    }
}
