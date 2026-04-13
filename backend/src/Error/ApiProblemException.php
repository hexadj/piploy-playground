<?php

namespace App\Error;

final class ApiProblemException extends \RuntimeException
{
    /**
     * @param array<string, mixed> $errors
     */
    public function __construct(
        private readonly int $status,
        private readonly string $title,
        private readonly string $type,
        string $detail,
        private readonly array $errors = [],
    ) {
        parent::__construct($detail);
    }

    /**
     * @param array<string, list<string>> $errors
     */
    public static function validation(array $errors): self
    {
        return new self(
            status: 422,
            title: 'Validation failed',
            type: 'https://piploy-playground.local/problems/validation-error',
            detail: 'One or more input fields are invalid.',
            errors: $errors,
        );
    }

    public static function invalidJson(): self
    {
        return new self(
            status: 400,
            title: 'Invalid JSON body',
            type: 'https://piploy-playground.local/problems/invalid-json',
            detail: 'Request body must be valid JSON.',
        );
    }

    public static function notFound(string $resourceName): self
    {
        return new self(
            status: 404,
            title: 'Resource not found',
            type: 'https://piploy-playground.local/problems/not-found',
            detail: sprintf('%s was not found.', $resourceName),
        );
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return array<string, mixed>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
