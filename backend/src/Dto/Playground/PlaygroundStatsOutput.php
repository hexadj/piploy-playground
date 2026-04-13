<?php

namespace App\Dto\Playground;

final class PlaygroundStatsOutput
{
    public function __construct(
        public readonly int $totalItems,
        public readonly int $activeItems,
        public readonly int $readyItems,
        public readonly float $averageScore,
    ) {
    }

    /**
     * @return array{
     *     totalItems: int,
     *     activeItems: int,
     *     readyItems: int,
     *     averageScore: float
     * }
     */
    public function toArray(): array
    {
        return [
            'totalItems' => $this->totalItems,
            'activeItems' => $this->activeItems,
            'readyItems' => $this->readyItems,
            'averageScore' => $this->averageScore,
        ];
    }
}
