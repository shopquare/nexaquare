<?php

declare(strict_types=1);

namespace App\Validators;

final class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleStr) {
            $ruleList = explode('|', $ruleStr);
            $val = trim((string) ($data[$field] ?? ''));
            $label = ucwords(str_replace('_', ' ', $field));

            foreach ($ruleList as $rule) {
                if ($rule === 'required' && $val === '') {
                    $errors[$field][] = "{$label} is required.";
                } elseif ($rule === 'email' && $val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "{$label} must be a valid email address.";
                } elseif (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if ($val !== '' && mb_strlen($val) < $min) {
                        $errors[$field][] = "{$label} must be at least {$min} characters.";
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if ($val !== '' && mb_strlen($val) > $max) {
                        $errors[$field][] = "{$label} must not exceed {$max} characters.";
                    }
                }
            }
        }

        return $errors;
    }
}
