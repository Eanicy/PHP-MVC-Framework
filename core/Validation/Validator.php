<?php
declare(strict_types=1);

namespace Core\Validation;

class Validator
{
    

    private array $errors;

    public function __construct()
    {
        $this->errors = [];
    }

    

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $rawValue = isset($data[$field]) ? $data[$field] : '';
            $value    = trim((string) $rawValue);

            foreach (explode('|', $ruleString) as $rule) {
                
                $parts        = array_pad(explode(':', $rule, 2), 2, null);
                $ruleName     = $parts[0];
                $ruleParam    = $parts[1];

                $passes = $this->checkRule($ruleName, $value, $ruleParam);

                if (!$passes) {
                    $message = $this->messageFor($field, $ruleName, $ruleParam);
                    $this->errors[$field][] = $message;

                    
                    
                    break;
                }
            }
        }

        return count($this->errors) === 0;
    }

    

    public function errors(): array
    {
        return $this->errors;
    }

    

    private function checkRule(string $ruleName, string $value, ?string $ruleParam): bool
    {
        if ($ruleName === 'required') {
            return $value !== '';
        }

        if ($ruleName === 'min') {
            $min = (int) $ruleParam;
            return mb_strlen($value) >= $min;
        }

        if ($ruleName === 'max') {
            $max = (int) $ruleParam;
            return mb_strlen($value) <= $max;
        }

        if ($ruleName === 'email') {
            
            if ($value === '') {
                return true;
            }
            return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
        }

        
        return true;
    }

    

    private function messageFor(string $field, string $ruleName, ?string $ruleParam): string
    {
        $label = ucfirst($field);

        if ($ruleName === 'required') {
            return "$label is required.";
        }
        if ($ruleName === 'min') {
            return "$label must be at least $ruleParam characters.";
        }
        if ($ruleName === 'max') {
            return "$label must be at most $ruleParam characters.";
        }
        if ($ruleName === 'email') {
            return "$label must be a valid email address.";
        }
        return "$label is invalid.";
    }
}
