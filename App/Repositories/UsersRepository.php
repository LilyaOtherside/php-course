<?php

namespace App\Repositories;

use App\Models\User;
use Core\Request;

class UsersRepository
{
    public function create(Request $request): bool
    {
        $fields = $request->all();

        if (isset($fields['password_confirm'])) {
            unset($fields['password_confirm']);
        }

        return User::create([
            ...$fields,
            'password' => password_hash($fields['password'], PASSWORD_ARGON2I),
        ]);
    }
}
