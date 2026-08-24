<?php

namespace Core\Auth;

use App\Models\Role;
use App\Models\User;

class WebAuth extends Auth
{
    public function set(User $user): void
    {
        $_SESSION['user'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => Role::find($user->role_id)?->name
        ];
    }

    public function data(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function destroy(): void
    {
        unset($_SESSION['user']);
    }
}