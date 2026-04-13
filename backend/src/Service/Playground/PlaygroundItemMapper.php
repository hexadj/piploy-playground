<?php

namespace App\Service\Playground;

use App\Dto\Playground\PlaygroundItemOutput;
use App\Entity\PlaygroundItem;

final class PlaygroundItemMapper
{
    public function toOutput(PlaygroundItem $item): PlaygroundItemOutput
    {
        return new PlaygroundItemOutput(
            id: (int) $item->getId(),
            title: $item->getTitle(),
            category: $item->getCategory(),
            status: $item->getStatus(),
            score: $item->getScore(),
            isActive: $item->isActive(),
            note: $item->getNote(),
            createdAt: $item->getCreatedAt()->format(\DateTimeInterface::ATOM),
            updatedAt: $item->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
