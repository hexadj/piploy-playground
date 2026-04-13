<?php

namespace App\Dto\Playground;

final class PlaygroundItemOutput
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $category,
        public readonly string $status,
        public readonly int $score,
        public readonly bool $isActive,
        public readonly ?string $note,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {
    }

    /**
     * @return array{
     *     id: int,
     *     title: string,
     *     category: string,
     *     status: string,
     *     score: int,
     *     isActive: bool,
     *     note: ?string,
     *     createdAt: string,
     *     updatedAt: string
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'status' => $this->status,
            'score' => $this->score,
            'isActive' => $this->isActive,
            'note' => $this->note,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
