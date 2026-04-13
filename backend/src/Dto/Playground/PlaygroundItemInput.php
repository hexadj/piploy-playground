<?php

namespace App\Dto\Playground;

use App\Service\Playground\PlaygroundCatalog;
use Symfony\Component\Validator\Constraints as Assert;

final class PlaygroundItemInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 120)]
    public ?string $title = null;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: PlaygroundCatalog::CATEGORIES)]
    public ?string $category = null;

    #[Assert\NotBlank]
    #[Assert\Choice(choices: PlaygroundCatalog::STATUSES)]
    public ?string $status = null;

    #[Assert\NotNull]
    #[Assert\Type('integer')]
    #[Assert\Range(min: 0, max: 100)]
    public mixed $score = null;

    #[Assert\NotNull]
    #[Assert\Type('bool')]
    public mixed $isActive = null;

    #[Assert\Length(max: 500)]
    public ?string $note = null;
}
