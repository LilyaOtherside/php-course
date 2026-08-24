<?php

namespace App\Validators\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use Core\Validator;

class Base extends Validator
{
    protected array $rules = [
        'name' =>  ['required', 'string', 'min:2', 'regex:/[a-zA-Z\s\-]+/i'],
        'price' =>  ['required', 'numeric'],
        'discount' =>  ['nullable', 'numeric'],
        'category_id' => ['nullable', 'integer']
    ];

    protected array $messages = [
        'name.regex' => 'Name should be more than 2 characters and contains letters with symbols (-)',
    ];

    protected function isCategoryExists(int|string|null $categoryId = null): bool
    {
        if (is_null($categoryId)) {
            return true;
        }

        $result = Category::where('id', '=', $categoryId)->exists();

        if (!$result) {
            $this->setError('category_id', "Category with id {$categoryId} does not exists");
        }

        return $result;
    }

    protected function isDuplicate(string $column, string $name, ?int $id = null): bool
    {
        $query = Product::where($column, '=', $name);

        if ($id) {
            $query = $query->and('id', '!=', $id);
        }

        $result = $query->exists();

        if ($result) {
            $this->setError($column, "Product with that $column=$name already exists");
        }

        return $result;
    }
}
