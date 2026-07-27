<?php

namespace App\Validators\Admin\Users;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Core\Validator;

class Base extends Validator
{
    protected array $rules = [
        'name' =>  ['required', 'string', 'min:2', 'regex:/[a-zA-Z\s\-]+/i'],
        'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9.!#$%&\'*+\/\?^_`{|}~-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i'],
        'password' => ['required', 'string', 'min:8', 'regex:/[a-zA-Z0-9.!#$%&\'*+\/\?^_`{|}~-]/'],
        'role_id' => ['required', 'integer']
    ];

    protected array $messages = [
        'name.regex' => 'Name should be more than 2 characters and contains letters with symbols (-)',
        'password.regex' => 'Password should be more than 8 characters',
        'email.regex' => 'Email is not a valid',
    ];

    protected function isDuplicate(string $column, string $name, ?int $id = null): bool
    {
        $query = User::where($column, '=', $name);

        if ($id) {
            $query = $query->and('id', '!=', $id);
        }

        $result = $query->exists();

        if ($result) {
            $this->setError($column, "User with that $column=$name already exists");
        }

        return $result;
    }

    protected function isRoleExists(int|string $roleId): bool
    {
        $result = Role::where('id', '=', $roleId)->exists();

        if (!$result) {
            $this->setError('role_id', "Role with that $roleId does not exist");
        }

        return $result;
    }
}
