<?php

namespace App\Service\Playground;

use App\Dto\Playground\PlaygroundItemInput;
use App\Error\ApiProblemException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class PlaygroundRequestDecoder
{
    public function __construct(private readonly ValidatorInterface $validator)
    {
    }

    public function decodeItemInput(Request $request): PlaygroundItemInput
    {
        try {
            /** @var mixed $payload */
            $payload = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ApiProblemException::invalidJson();
        }

        if (!is_array($payload)) {
            throw ApiProblemException::invalidJson();
        }

        $input = new PlaygroundItemInput();
        $input->title = $this->toTrimmedString($payload['title'] ?? null);
        $input->category = $this->toTrimmedString($payload['category'] ?? null);
        $input->status = $this->toTrimmedString($payload['status'] ?? null);
        $input->score = $payload['score'] ?? null;
        $input->isActive = $payload['isActive'] ?? null;
        $input->note = $this->toOptionalTrimmedString($payload['note'] ?? null);

        $violations = $this->validator->validate($input);
        if (0 === $violations->count()) {
            return $input;
        }

        /** @var array<string, list<string>> $errors */
        $errors = [];
        foreach ($violations as $violation) {
            \assert($violation instanceof ConstraintViolationInterface);
            $field = '' === $violation->getPropertyPath() ? 'payload' : $violation->getPropertyPath();
            $errors[$field] ??= [];
            $errors[$field][] = $violation->getMessage();
        }

        throw ApiProblemException::validation($errors);
    }

    private function toTrimmedString(mixed $value): ?string
    {
        if (null === $value || !is_scalar($value)) {
            return null;
        }

        return trim((string) $value);
    }

    private function toOptionalTrimmedString(mixed $value): ?string
    {
        if (null === $value) {
            return null;
        }

        if (!is_scalar($value)) {
            return null;
        }

        $normalized = trim((string) $value);

        return '' === $normalized ? null : $normalized;
    }
}
