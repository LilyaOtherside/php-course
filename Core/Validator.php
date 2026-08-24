<?php

namespace Core;

use Core\Request;

class Validator extends Request
{
    protected array $rules = [], $errors = [], $messages = [], $attributes = [];

    private const array DEFAULT_MESSAGES = [
        'required' => 'The :attribute field is required.',
        'string' => 'The :attribute must be a string.',
        'email' => 'The :attribute must be a valid email address.',
        'numeric' => 'The :attribute must be a number.',
        'integer' => 'The :attribute must be an integer.',
        'boolean' => 'The :attribute must be true or false.',
        'array' => 'The :attribute must be an array.',
        'min.string' => 'The :attribute must be at least :min characters.',
        'min.numeric' => 'The :attribute must be at least :min.',
        'max.string' => 'The :attribute may not be greater than :max characters.',
        'max.numeric' => 'The :attribute may not be greater than :max.',
        'gt' => 'The :attribute must be greater than :value.',
        'gte' => 'The :attribute must be greater than or equal :value.',
        'lt' => 'The :attribute must be less than :value.',
        'lte' => 'The :attribute must be less than or equal :value.',
        'regex' => 'The :attribute format is invalid.',
        'in' => 'The selected :attribute is invalid.',
        'nullable' => '',
    ];

    public function validate(): bool
    {
        $this->errors = [];
        $fields = $this->all();

        foreach ($this->rules as $field => $rulesArray) {
            $valueExists = array_key_exists($field, $fields);
            $value = $fields[$field] ?? null;
            $parsedRule = $this->normalizeRules($rulesArray);

            foreach ($parsedRule as [$rule, $parameters]) {
                if (!$valueExists && $rule !== 'required') {
                    continue;
                }

                if (!$this->runRule($rule, $value, $parameters)) {
                    $this->setRuleError($field, $rule, $parameters, $value);
//                    break;
                }
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    protected function setError(string $key, string $message): void
    {
        $this->errors[$key] = $message;
    }

    private function setRuleError(string $field, string $rule, array $parameters, mixed $value): void
    {
        $messageKey = "$field.$rule";
        $attribute = $this->attributes[$field] ?? $field;

        $defaultKey = in_array($rule, ['min', 'max'])
            ? $rule . '.' . (is_numeric($value) ? 'numeric' : 'string')
            : $rule;

        $template = $this->messages[$messageKey]
            ?? $this->messages[$rule]
            ?? self::DEFAULT_MESSAGES[$defaultKey]
            ?? 'The :attribute is invalid.';

        $replacements = [
            ':attribute' => $attribute,
            ':min' => $parameters[0] ?? '',
            ':max' => $parameters[0] ?? '',
            ':value' => $parameters[0] ?? false,
        ];

        $message = str_replace(
            array_keys($replacements),
            array_values($replacements),
            $template
        );
        $this->setError($field, $message);
    }

    private function runRule(string $rule, $value, array $parameters): bool
    {
        return match ($rule) {
            'required' => !$this->isEmptyValue($value),
            'string' => is_string($value),
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'numeric' => is_numeric($value),
            'integer' => filter_var($value, FILTER_VALIDATE_INT) !== false,
            'boolean' => is_bool($value) || in_array($value, [0, 1, '0', '1', true, false], true),
            'array' => is_array($value),
            'min' => $this->validateMin($value, $parameters[0] ?? null),
            'max' => $this->validateMax($value, $parameters[0] ?? null),
            'regex' => $this->validateRegex($value, $parameters[0] ?? null),
            default => true
        };
    }

    public function isEmptyValue(mixed $value): bool
    {
        return $value === null || $value === '';
    }

    public function validateRegex(mixed $value, string $pattern): bool
    {
        return @preg_match($pattern, (string) $value) === 1;
    }

    private function validateMin(mixed $value, mixed $limit): bool
    {
        if (is_numeric($value)) {
            return $value >= (float) $limit;
        }

        return mb_strlen((string) $value) >= (int) $limit;
    }

    private function validateMax(mixed $value, mixed $limit): bool
    {
        if (is_numeric($value)) {
            return $value <= (float) $limit;
        }

        return mb_strlen((string) $value) <= (int) $limit;
    }

    private function normalizeRules(array $rulesArray): array
    {
        $normalized = [];

        foreach ($rulesArray as $rule) {
            $normalized[] = $this->parseRule($rule);
        }

        return $normalized;
    }

    private function parseRule(string $rule): array
    {
        if (str_contains($rule, ':')) {
            [$name, $parametersString] = explode(':', $rule, 2);
            return [$name, [$parametersString]];
        }
        return [$rule, []];
    }

    protected function isPositive(float $value, string $key, string $message): bool
    {
        $result = $value >= 0;

        if (!$result) {
            $this->setError($key, $message);
        }

        return $result;
    }
}
