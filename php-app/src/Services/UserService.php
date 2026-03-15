<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    /** @var User[] */
    private array $users = [];

    public function __construct()
    {
        $this->users = [
            new User(1, 'Alice', 'alice@example.com', '2024-01-15'),
            new User(2, 'Bob', 'bob@example.com', '2024-02-20'),
            new User(3, 'Charlie', null, '2024-03-10'),
        ];
    }

    /** @return User[] */
    public function all(): array
    {
        return $this->users;
    }

    public function find(int $id): ?User
    {
        foreach ($this->users as $user) {
            if ($user->id === $id) {
                return $user;
            }
        }
        return null;
    }

    public function create(string $name, string $email): User
    {
        $id = max(array_map(fn(User $u) => $u->id, $this->users)) + 1;
        $user = new User($id, $name, $email, date('Y-m-d'));
        $this->users[] = $user;
        return $user;
    }

    /**
     * Validates user data before creation.
     * BUG: Does not validate email, just name.
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'Name is required';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email must be a valid email address';
        }

        return $errors;
    }
}
