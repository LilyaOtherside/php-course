<?php

namespace Seeders\Setup;

use App\Enums\RolesEnum;
use App\Models\Role;
use App\Models\User;
use Core\Seeders;
use Exception;

class AdminSeeder extends Seeders
{
    public function run(): void
    {
        $role = Role::findBy('name', RolesEnum::ADMIN->value);

        if (!$role) {
            throw new Exception('Role "admin" does not exists.');
        }

        if (!User::where('email', '=',  getenv('ADMIN_EMAIL'))->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => getenv('ADMIN_EMAIL'),
                'password' => password_hash(getenv('ADMIN_PASSWORD'), PASSWORD_ARGON2I),
                'role_id' => $role->id
            ]);
        }
    }
}
