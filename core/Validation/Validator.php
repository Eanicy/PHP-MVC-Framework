<?php
declare(strict_types=1);

namespace Core\Validation;

final class Validator
{
    private array $errors = [];

    

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];
        foreach ($rules as $field => $ruleString) {
            $value = trim((string) ($data[$field] ?? ''));
            foreach (explode('|', $ruleString) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $ok = match ($name) {
                    'required' => $value !== '',
                    'min'      => mb_strlen($value) >= (int) $param,
                    'max'      => mb_strlen($value) <= (int) $param,
                    'email'    => $value === '' || filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
                    default    => true,
                };
                if (!$ok) {
                    $this->errors[$field][] = $this->messageFor($field, $name, $param);
                    break;
                }
            }
        }
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function messageFor(string $field, string $rule, ?string $param): string
    {
        return match ($rule) {
            'required' => ucfirst($field) . ' is required.',
            'min'      => ucfirst($field) . " must be at least $param characters.",
            'max'      => ucfirst($field) . " must be at most $param characters.",
            'email'    => ucfirst($field) . ' must be a valid email address.',
            default    => ucfirst($field) . ' is invalid.',
        };
    }
}
