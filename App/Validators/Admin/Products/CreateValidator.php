<?php

namespace App\Validators\Admin\Products;

class CreateValidator extends Base
{
    public function validate(): bool
    {
        $slug = $this->get('slug', slug($this->get('name')));

        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name')),
            !$this->isDuplicate('slug', $slug),
            $this->isPositive((float) $this->get('price'), 'price', 'Price should be more than 0'),
            $this->isPositive((float) $this->get('discount'), 'discount', 'Discount should be more than 0'),
            $this->isCategoryExists($this->get('category_id'))
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
