<?php

namespace App\Validators\Admin\Ingredients;

class CreateValidator extends Base
{
    public function validate(): bool
    {
        $result = [
            parent::validate(),
            !$this->isDuplicate('name', $this->get('name')),
//            $this->isPositive($this->get('amount'), 'amount', 'Amount must be greater than 0'),
        ];

        return array_all($result, fn ($item) => $item === true);
    }
}
