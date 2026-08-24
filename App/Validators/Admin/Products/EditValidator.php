<?php

namespace App\Validators\Admin\Products;

class EditValidator extends Base
{
    public function validate(): bool
    {
        $productId = (int)($this->request('id') ?? $this->get('id'));
        $slug = $this->get('slug', slug($this->get('name')));

        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name'), $productId),
            !$this->isDuplicate('slug', $slug, $productId),
            $this->isPositive((float) $this->get('price'), 'price', 'Price should be more than 0'),
            $this->isPositive((float) $this->get('discount'), 'discount', 'Discount should be more than 0'),
            $this->isCategoryExists((int)$this->get('category_id'))
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
