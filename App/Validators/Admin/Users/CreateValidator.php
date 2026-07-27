<?php

namespace App\Validators\Admin\Users;

class CreateValidator extends Base
{
    public function validate(): bool
    {
        $result = [
            parent::validate(),
            !$this->isDuplicate('email', $this->get('email')),
            $this->isRoleExists($this->get('role_id')),
            $this->isEqualPassword($this->get('password'), $this->get('password_confirm')),
        ];

        return array_all($result, fn ($item) => $item === true);
    }

    protected function isEqualPassword(string $password, string $passwordConfirm): bool
    {
        $result = $password === $passwordConfirm;

        if (!$result) {
            $this->setError('password', 'Password Confirmation does not match');
        }

        return $result;
    }
}
