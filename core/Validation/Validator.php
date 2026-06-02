<?php
declare(strict_types=1);

namespace Core\Validation;

class Validator
{
    // Collected validation messages keyed by field name; controllers read this after validate().
    private array $errors;

    public function __construct()
    {
        // Start with no errors for a new validator instance.
        $this->errors = [];
    }

    // ContactController calls this before create/update to check submitted form fields.
    public function validate(array $data, array $rules): bool
    {
        // Reset errors so repeated validations on the same object do not leak old messages.
        $this->errors = [];

        // Each rule entry maps a field name to a pipe-delimited string like required|min:2.
        foreach ($rules as $field => $ruleString) {
            // Read the raw field value or use an empty string when the field is missing.
            $rawValue = isset($data[$field]) ? $data[$field] : '';
            // Cast and trim so validation checks compare clean strings.
            $value    = trim((string) $rawValue);

            // Run each rule in order for the current field.
            foreach (explode('|', $ruleString) as $rule) {
                // Split rules with parameters, such as max:120, into name and parameter.
                $parts        = array_pad(explode(':', $rule, 2), 2, null);
                // Rule name controls which branch checkRule() runs.
                $ruleName     = $parts[0];
                // Rule parameter supplies values like the minimum or maximum length.
                $ruleParam    = $parts[1];

                // Ask the rule checker whether this field value passes the current rule.
                $passes = $this->checkRule($ruleName, $value, $ruleParam);

                // On failure, store one user-facing message for this field and stop checking more rules.
                if (!$passes) {
                    // Build a readable error message for the failed rule.
                    $message = $this->messageFor($field, $ruleName, $ruleParam);
                    // Add the message under the field name for the view to display.
                    $this->errors[$field][] = $message;

                    // Stop at the first failure per field so the form does not overwhelm the user.
                    break;
                }
            }
        }

        // Validation passes only when no field collected errors.
        return count($this->errors) === 0;
    }

    // Controllers call this after validate() fails and pass the array into form views.
    public function errors(): array
    {
        // Return the collected messages keyed by field.
        return $this->errors;
    }

    // Applies one named rule to one already-trimmed string value.
    private function checkRule(string $ruleName, string $value, ?string $ruleParam): bool
    {
        // required means the trimmed value cannot be empty.
        if ($ruleName === 'required') {
            return $value !== '';
        }

        // min means the string must have at least the configured number of characters.
        if ($ruleName === 'min') {
            $min = (int) $ruleParam;
            return mb_strlen($value) >= $min;
        }

        // max means the string must have no more than the configured number of characters.
        if ($ruleName === 'max') {
            $max = (int) $ruleParam;
            return mb_strlen($value) <= $max;
        }

        // email validates optional email fields using PHP's built-in email filter.
        if ($ruleName === 'email') {
            // Empty optional emails are accepted; required is handled by its own rule.
            if ($value === '') {
                return true;
            }
            // FILTER_VALIDATE_EMAIL returns false when the address is invalid.
            return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
        }

        // phone validates common phone characters and requires enough digits to be useful.
        if ($ruleName === 'phone') {
            // Empty optional phone fields are accepted unless required also appears.
            if ($value === '') {
                return true;
            }

            // Allow an optional leading plus and common separators.
            $hasValidCharacters = preg_match('/^\+?[0-9][0-9\s().-]*$/', $value) === 1;
            // Count digits separately so separators do not make a short phone number look valid.
            preg_match_all('/\d/', $value, $digits);

            // Require valid characters and at least seven digits.
            return $hasValidCharacters && count($digits[0]) >= 7;
        }

        // letters_min is used for company so a value has enough alphabetic content.
        if ($ruleName === 'letters_min') {
            // Empty optional values are accepted unless required also appears.
            if ($value === '') {
                return true;
            }

            // Count ASCII letters in the value.
            preg_match_all('/[A-Za-z]/', $value, $letters);
            // Compare the letter count to the configured minimum.
            return count($letters[0]) >= (int) $ruleParam;
        }

        // Unknown rules are ignored so adding unsupported text does not break validation.
        return true;
    }

    // Converts a failed rule into the message displayed beside the form field.
    private function messageFor(string $field, string $ruleName, ?string $ruleParam): string
    {
        // Make a simple label from the field name, such as name -> Name.
        $label = ucfirst($field);

        // Message for required fields.
        if ($ruleName === 'required') {
            return "$label is required.";
        }
        // Message for too-short fields.
        if ($ruleName === 'min') {
            return "$label must be at least $ruleParam characters.";
        }
        // Message for too-long fields.
        if ($ruleName === 'max') {
            return "$label must be at most $ruleParam characters.";
        }
        // Message for invalid emails.
        if ($ruleName === 'email') {
            return "$label must be a valid email address.";
        }
        // Message for invalid phone numbers.
        if ($ruleName === 'phone') {
            return "$label must be a valid phone number.";
        }
        // Message for values without enough letters.
        if ($ruleName === 'letters_min') {
            return "$label must contain at least $ruleParam letters.";
        }
        // Fallback message for unknown rules.
        return "$label is invalid.";
    }
}
