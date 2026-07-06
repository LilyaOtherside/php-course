<?php

namespace App\Validators;

use App\Models\User;
use Core\Validator;

class AuthValidator extends Validator
{
    protected const string ERROR_MESSAGE = 'Invalid email or password';

    protected array $rules = [
        'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9.!#$%&\'*+\/\?^_`{|}~-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i'],
        'password' => ['required', 'string', 'min:8', 'regex:/[a-zA-Z0-9.!#$%&\'*+\/\?^_`{|}~-]/'],
    ];

    protected array $messages = [
        'email.required' => self::ERROR_MESSAGE,
        'email.email' => self::ERROR_MESSAGE,
        'email.regex' => self::ERROR_MESSAGE,
        'password.required' => self::ERROR_MESSAGE,
        'password.string' => self::ERROR_MESSAGE,
        'password.min' => self::ERROR_MESSAGE,
    ];

    public function validate(): bool
    {
        $result = [
            parent::validate(),
            $this->checkEmailOnExists($this->get('email'))
        ];

        return array_all($result, fn($item) => $item === true);
    }

    protected function checkEmailOnExists(string $email): bool
    {
        $result = User::where('email', 'LIKE', $email)->exists();

        if (!$result) {
            $this->setError('email', self::ERROR_MESSAGE);
        }

        return $result;
    }
}
