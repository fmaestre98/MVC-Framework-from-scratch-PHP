<?php

declare(strict_types=1);

namespace Lib;

class Validator
{
    /** @param array<string, mixed> $data */
    /** @param array<string, string> $rules */
    /** @param array<string, list<string>> $errors */
    public function __construct(
        private array $data,
        private array $rules,
        private array $errors = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $rules
     */
    public static function make(array $data, array $rules): self
    {
        $validator = new self($data, $rules);
        $validator->validate();
        return $validator;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string, list<string>> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return array<string, mixed> */
    public function validated(): array
    {
        $validated = [];
        foreach (array_keys($this->rules) as $field) {
            if (array_key_exists($field, $this->data)) {
                $validated[$field] = $this->data[$field];
            }
        }

        return $validated;
    }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
    }

    private function applyRule(string $field, mixed $value, string $rule): void
    {
        [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);
        $stringValue = is_scalar($value) ? trim((string) $value) : '';

        $failed = match ($name) {
            'required' => $value === null || $stringValue === '',
            'email' => $stringValue !== '' && filter_var($stringValue, FILTER_VALIDATE_EMAIL) === false,
            'min' => $stringValue !== '' && mb_strlen($stringValue) < (int) $parameter,
            'max' => $stringValue !== '' && mb_strlen($stringValue) > (int) $parameter,
            default => false,
        };

        if ($failed) {
            $this->errors[$field][] = $this->message($field, $name, $parameter);
        }
    }

    private function message(string $field, string $rule, ?string $parameter): string
    {
        return match ($rule) {
            'required' => ucfirst($field) . ' is required.',
            'email' => ucfirst($field) . ' must be a valid email.',
            'min' => ucfirst($field) . ' must be at least ' . $parameter . ' characters.',
            'max' => ucfirst($field) . ' must be at most ' . $parameter . ' characters.',
            default => ucfirst($field) . ' is invalid.',
        };
    }
}
