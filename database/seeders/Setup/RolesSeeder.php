<?php

namespace Seeders\Setup;

use App\Enums\RolesEnum;
use App\Models\Role;
use Core\Seeders;

class RolesSeeder extends Seeders
{

    public function run(): void
    {
        foreach (RolesEnum::cases() as $role) {
            if (!Role::findBy('name', $role->value)) {
                Role::create([
                    'name' => $role->value,
                ]);
            }
        }
    }
}
