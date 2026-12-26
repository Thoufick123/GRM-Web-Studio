<?php
/**
 * Validator
 * Server-side input validation engine
 */

namespace App\Core;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Create validator instance
     */
    public static function make(array $data): self
    {
        return new self($data);
    }

    /**
     * Validate required field
     */
    public function required(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? null;

        if ($value === null || (is_string($value) && trim($value) === '')) {
            $this->errors[$field][] = "{$label} is required.";
        }

        return $this;
    }

    public function email(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value)) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field][] = "{$label} must be a valid email format.";
            } else {
                $domain = substr(strrchr($value, "@"), 1);
                // Check for DNS MX records to verify domain can actually receive emails
                if (!checkdnsrr($domain, 'MX')) {
                    $this->errors[$field][] = "{$label} has an invalid or inactive domain.";
                }
            }
        }

        return $this;
    }

    /**
     * Validate minimum string length
     */
    public function minLength(string $field, int $min, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && mb_strlen(trim($value)) < $min) {
            $this->errors[$field][] = "{$label} must be at least {$min} characters.";
        }

        return $this;
    }

    /**
     * Validate maximum string length
     */
    public function maxLength(string $field, int $max, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && mb_strlen(trim($value)) > $max) {
            $this->errors[$field][] = "{$label} must be no more than {$max} characters.";
        }

        return $this;
    }

    /**
     * Validate URL format
     */
    public function url(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->errors[$field][] = "{$label} must be a valid URL.";
        }

        return $this;
    }

    /**
     * Validate numeric value
     */
    public function numeric(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && !is_numeric($value)) {
            $this->errors[$field][] = "{$label} must be a number.";
        }

        return $this;
    }

    /**
     * Validate number range
     */
    public function between(string $field, int $min, int $max, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? null;

        if ($value !== null && $value !== '' && is_numeric($value)) {
            if ((float)$value < $min || (float)$value > $max) {
                $this->errors[$field][] = "{$label} must be between {$min} and {$max}.";
            }
        }

        return $this;
    }

    /**
     * Validate slug format
     */
    public function slug(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value)) {
            $this->errors[$field][] = "{$label} must contain only lowercase letters, numbers, and hyphens.";
        }

        return $this;
    }

    /**
     * Validate value is in allowed list
     */
    public function in(string $field, array $allowed, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);
        $value = $this->data[$field] ?? '';

        if (!empty($value) && !in_array($value, $allowed, true)) {
            $this->errors[$field][] = "{$label} must be one of: " . implode(', ', $allowed) . ".";
        }

        return $this;
    }

    /**
     * Validate file upload (MIME type)
     */
    public function fileMime(string $field, array $allowedMimes, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);

        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES[$field]['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMimes, true)) {
                $this->errors[$field][] = "{$label} must be one of: " . implode(', ', $allowedMimes) . ".";
            }
        }

        return $this;
    }

    /**
     * Validate file size (in bytes)
     */
    public function fileSize(string $field, int $maxBytes, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);

        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            if ($_FILES[$field]['size'] > $maxBytes) {
                $maxMb = round($maxBytes / (1024 * 1024), 1);
                $this->errors[$field][] = "{$label} must be no larger than {$maxMb}MB.";
            }
        }

        return $this;
    }

    /**
     * Validate file is required
     */
    public function fileRequired(string $field, ?string $label = null): self
    {
        $label = $label ?? $this->humanize($field);

        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            $this->errors[$field][] = "{$label} is required.";
        }

        return $this;
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Get all errors
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error for a field
     */
    public function firstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * Get all errors as flat array
     */
    public function allErrors(): array
    {
        $flat = [];
        foreach ($this->errors as $fieldErrors) {
            foreach ($fieldErrors as $error) {
                $flat[] = $error;
            }
        }
        return $flat;
    }

    /**
     * Convert field name to human-readable label
     */
    private function humanize(string $field): string
    {
        return ucfirst(str_replace(['_', '-'], ' ', $field));
    }

    /**
     * Generate a URL-safe slug from a string
     */
    public static function generateSlug(string $text): string
    {
        $slug = mb_strtolower($text, 'UTF-8');
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return trim($slug, '-');
    }
}
