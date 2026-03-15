<?php

namespace App\Controllers;

use App\Models\User;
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
     * Supports pagination via `page` and `per_page` query parameters.
     * Defaults: page=1, per_page=10. Returns empty data for pages beyond last.
     */
    public function index(array $params = []): array
    {
        $page    = max(1, (int) ($params['page']     ?? 1));
        $perPage = max(1, (int) ($params['per_page'] ?? 10));

        $users      = $this->userService->all();
        $total      = count($users);
        $totalPages = (int) ceil($total / $perPage);

        $paginatedUsers = array_slice($users, ($page - 1) * $perPage, $perPage);

        return [
            'status' => 200,
            'body'   => json_encode([
                'data' => array_map(fn(User $u) => $u->toArray(), $paginatedUsers),
                'meta' => [
                    'page'        => $page,
                    'per_page'    => $perPage,
                    'total'       => $total,
                    'total_pages' => $totalPages,
                ],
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
        $errors = $this->userService->validate($data);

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
