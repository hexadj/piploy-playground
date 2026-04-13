<?php

namespace App\EventSubscriber;

use App\Error\ApiProblemException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class ApiProblemSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

        $exception = $event->getThrowable();
        if (!$exception instanceof ApiProblemException) {
            return;
        }

        $payload = [
            'type' => $exception->getType(),
            'title' => $exception->getTitle(),
            'status' => $exception->getStatus(),
            'detail' => $exception->getMessage(),
        ];

        if ([] !== $exception->getErrors()) {
            $payload['errors'] = $exception->getErrors();
        }

        $event->setResponse(new JsonResponse(
            $payload,
            $exception->getStatus(),
            ['Content-Type' => 'application/problem+json']
        ));
    }
}
