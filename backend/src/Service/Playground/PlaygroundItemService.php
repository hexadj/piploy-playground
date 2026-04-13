<?php

namespace App\Service\Playground;

use App\Dto\Playground\PlaygroundItemInput;
use App\Dto\Playground\PlaygroundStatsOutput;
use App\Entity\PlaygroundItem;
use App\Error\ApiProblemException;
use App\Repository\PlaygroundItemRepository;
use Doctrine\ORM\EntityManagerInterface;

final class PlaygroundItemService
{
    public function __construct(
        private readonly PlaygroundItemRepository $repository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return list<PlaygroundItem>
     */
    public function listItems(): array
    {
        return $this->repository->findAllForPlayground();
    }

    public function createItem(PlaygroundItemInput $input): PlaygroundItem
    {
        $item = new PlaygroundItem();
        $this->applyInput($item, $input);

        $this->entityManager->persist($item);
        $this->entityManager->flush();

        return $item;
    }

    public function updateItem(int $itemId, PlaygroundItemInput $input): PlaygroundItem
    {
        $item = $this->getOrFail($itemId);
        $this->applyInput($item, $input);
        $this->entityManager->flush();

        return $item;
    }

    public function deleteItem(int $itemId): void
    {
        $item = $this->getOrFail($itemId);
        $this->entityManager->remove($item);
        $this->entityManager->flush();
    }

    public function getStats(): PlaygroundStatsOutput
    {
        return new PlaygroundStatsOutput(
            totalItems: $this->repository->count([]),
            activeItems: $this->repository->countActiveItems(),
            readyItems: $this->repository->countByStatus('ready'),
            averageScore: round($this->repository->averageScore(), 2),
        );
    }

    public function countItems(): int
    {
        return $this->repository->count([]);
    }

    private function getOrFail(int $itemId): PlaygroundItem
    {
        $item = $this->repository->find($itemId);
        if ($item instanceof PlaygroundItem) {
            return $item;
        }

        throw ApiProblemException::notFound(sprintf('Playground item #%d', $itemId));
    }

    private function applyInput(PlaygroundItem $item, PlaygroundItemInput $input): void
    {
        $item
            ->setTitle((string) $input->title)
            ->setCategory((string) $input->category)
            ->setStatus((string) $input->status)
            ->setScore((int) $input->score)
            ->setIsActive((bool) $input->isActive)
            ->setNote($input->note);
    }
}
