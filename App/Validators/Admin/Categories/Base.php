<?php

namespace App\Validators\Admin\Categories;

use App\Models\Category;
use Core\Validator;

class Base extends Validator
{
    protected array $rules = [
        'name' =>  ['required', 'string', 'min:2', 'regex:/[a-zA-Z\s\-]+/i'],
        'parent_id' =>  ['nullable'],
    ];

    protected array $messages = [
        'name.regex' => 'Name should be more than 2 characters and contains letters with symbols (-)',
    ];

    protected function isDuplicate(string $column, string $name, ?int $id = null): bool
    {
        $query = Category::where($column, '=', $name);

        if ($id) {
            $query = $query->and('id', '!=', $id);
        }

        $result = $query->exists();

        if ($result) {
            $this->setError($column, "Category with that $column=$name already exists");
        }

        return $result;
    }
}
