<?php

namespace App\Validators\Admin\Ingredients;

class EditValidator extends Base
{
    public function validate(): bool
    {
        $categoryId = (int)($this->request('id') ?? $this->get('id'));

        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name'), $categoryId),
//            $this->isPositive($this->get('amount'), 'amount', 'Amount must be greater than 0'),
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
