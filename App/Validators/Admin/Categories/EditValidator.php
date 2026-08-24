<?php

namespace App\Validators\Admin\Categories;

class EditValidator extends Base
{
    public function validate(): bool
    {
        $categoryId = (int)($this->request('id') ?? $this->get('id'));
        $slug = $this->get('slug', slug($this->get('name')));

        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name'), $categoryId),
            !$this->isDuplicate('slug', $slug, $categoryId),
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
