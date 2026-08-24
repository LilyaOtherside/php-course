<?php

namespace App\Validators\Admin\Categories;

class CreateValidator extends Base
{
    public function validate(): bool
    {
        $slug = $this->get('slug', slug($this->get('name')));

        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name')),
            !$this->isDuplicate('slug', $slug),
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
