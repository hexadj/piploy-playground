<?php

namespace App\Controller\Api;

use App\Service\Playground\PlaygroundItemMapper;
use App\Service\Playground\PlaygroundItemService;
use App\Service\Playground\PlaygroundRequestDecoder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class PlaygroundItemController extends AbstractController
{
    public function __construct(
        private readonly PlaygroundItemService $service,
        private readonly PlaygroundItemMapper $mapper,
        private readonly PlaygroundRequestDecoder $decoder,
    ) {
    }

    #[Route('/playground-items', name: 'api_playground_items_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $items = array_map(
            fn ($item) => $this->mapper->toOutput($item)->toArray(),
            $this->service->listItems()
        );

        return $this->json([
            'items' => $items,
        ]);
    }

    #[Route('/playground-items', name: 'api_playground_items_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $input = $this->decoder->decodeItemInput($request);
        $item = $this->service->createItem($input);

        return $this->json(
            ['item' => $this->mapper->toOutput($item)->toArray()],
            JsonResponse::HTTP_CREATED
        );
    }

    #[Route('/playground-items/{id}', name: 'api_playground_items_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $input = $this->decoder->decodeItemInput($request);
        $item = $this->service->updateItem($id, $input);

        return $this->json([
            'item' => $this->mapper->toOutput($item)->toArray(),
        ]);
    }

    #[Route('/playground-items/{id}', name: 'api_playground_items_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $this->service->deleteItem($id);

        return $this->json(null, JsonResponse::HTTP_NO_CONTENT);
    }

    #[Route('/playground-stats', name: 'api_playground_stats', methods: ['GET'])]
    public function stats(): JsonResponse
    {
        return $this->json([
            'stats' => $this->service->getStats()->toArray(),
        ]);
    }
}
