<?php
/**
 * Nova Wood - Input Validator
 *
 * Rule-based validation engine with built-in rules:
 * required, min, max, email, numeric, unique, confirmed, regex, etc.
 */

declare(strict_types=1);

namespace App\Validation;

use App\Core\Database;

class Validator
{
    private array $errors  = [];
    private array $data    = [];
    private array $rules   = [];
    private array $messages = [];

    /**
     * Create a new validator instance.
     *
     * @param array $data  Input data to validate
     * @param array $rules Field => rule-string pairs (e.g., 'email' => 'required|email|max:180')
     * @param array $messages Custom error messages
     */
    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data     = $data;
        $this->rules    = $rules;
        $this->messages = $messages;
    }

    /**
     * Static factory.
     */
    public static function make(array $data, array $rules, array $messages = []): static
    {
        return new static($data, $rules, $messages);
    }

    /**
     * Run all validations and return true if all pass.
     */
    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }

        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->validate();
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    // -------------------------------------------------------
    // Rule Engine
    // -------------------------------------------------------

    private function applyRule(string $field, mixed $value, string $rule): void
    {
        [$ruleName, $param] = array_pad(explode(':', $rule, 2), 2, null);

        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, $ruleName, "{$field} is required.");
                }
                break;

            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, $ruleName, "{$field} must be a valid email address.");
                }
                break;

            case 'min':
                if ($value !== null && mb_strlen((string) $value) < (int) $param) {
                    $this->addError($field, $ruleName, "{$field} must be at least {$param} characters.");
                }
                break;

            case 'max':
                if ($value !== null && mb_strlen((string) $value) > (int) $param) {
                    $this->addError($field, $ruleName, "{$field} must not exceed {$param} characters.");
                }
                break;

            case 'numeric':
                if ($value !== null && $value !== '' && !is_numeric($value)) {
                    $this->addError($field, $ruleName, "{$field} must be a number.");
                }
                break;

            case 'integer':
                if ($value !== null && $value !== '' && !ctype_digit((string) $value)) {
                    $this->addError($field, $ruleName, "{$field} must be an integer.");
                }
                break;

            case 'min_value':
                if ($value !== null && (float) $value < (float) $param) {
                    $this->addError($field, $ruleName, "{$field} must be at least {$param}.");
                }
                break;

            case 'max_value':
                if ($value !== null && (float) $value > (float) $param) {
                    $this->addError($field, $ruleName, "{$field} must not be greater than {$param}.");
                }
                break;

            case 'confirmed':
                $confirmKey = $field . '_confirmation';
                if ($value !== ($this->data[$confirmKey] ?? null)) {
                    $this->addError($field, $ruleName, "{$field} confirmation does not match.");
                }
                break;

            case 'in':
                $allowed = explode(',', $param ?? '');
                if ($value !== null && !in_array($value, $allowed, true)) {
                    $this->addError($field, $ruleName, "{$field} must be one of: {$param}.");
                }
                break;

            case 'regex':
                if ($value && !preg_match($param, (string) $value)) {
                    $this->addError($field, $ruleName, "{$field} format is invalid.");
                }
                break;

            case 'url':
                if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, $ruleName, "{$field} must be a valid URL.");
                }
                break;

            case 'unique':
                // Format: unique:table,column,exceptId
                [$table, $column, $exceptId] = array_pad(explode(',', $param ?? ''), 3, null);
                if ($value) {
                    $db  = Database::getInstance();
                    $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?";
                    $params = [$value];
                    if ($exceptId) {
                        $sql .= ' AND id != ?';
                        $params[] = $exceptId;
                    }
                    $count = (int) $db->fetchColumn($sql, $params);
                    if ($count > 0) {
                        $this->addError($field, $ruleName, "{$field} is already taken.");
                    }
                }
                break;

            case 'image':
                $file = $this->data[$field] ?? null;
                if ($file && isset($file['type'])) {
                    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!in_array($file['type'], $allowed, true)) {
                        $this->addError($field, $ruleName, "{$field} must be a valid image (jpg, png, gif, webp).");
                    }
                }
                break;

            case 'nullable':
                // Skip further validation if value is empty
                if (empty($value)) {
                    return;
                }
                break;

            case 'sometimes':
                // Only validate if field is present
                if (!array_key_exists($field, $this->data)) {
                    return;
                }
                break;
        }
    }

    private function addError(string $field, string $rule, string $defaultMessage): void
    {
        $key     = "{$field}.{$rule}";
        $message = $this->messages[$key] ?? $this->messages[$field] ?? $defaultMessage;
        $this->errors[$field][] = $message;
    }
}
