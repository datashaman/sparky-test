<?php

namespace App\Requests;

abstract class FormRequest
{
    public function __construct(protected array $data)
    {
    }

    /**
     * Returns an associative array of field => rule-string pairs.
     * Rules are pipe-delimited, e.g. 'required|email'.
     *
     * @return array<string, string>
     */
    abstract public function rules(): array;

    /**
     * Validates $this->data against the rules defined in rules().
     * Returns an array of human-readable error strings (empty if valid).
     *
     * Supported rules:
     *   required  — field must exist and be non-empty
     *   email     — field must be a valid email address (via filter_var)
     *
     * @return string[]
     */
    public function validate(): array
    {
        $errors = [];

        foreach ($this->rules() as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $label = ucfirst($field);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                switch ($rule) {
                    case 'required':
                        if ($value === null || $value === '') {
                            $errors[] = "{$label} is required";
                        }
                        break;

                    case 'email':
                        if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "{$label} must be a valid email address";
                        }
                        break;
                }
            }
        }

        return $errors;
    }
}
