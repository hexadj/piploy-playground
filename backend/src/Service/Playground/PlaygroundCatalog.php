<?php

namespace App\Service\Playground;

final class PlaygroundCatalog
{
    /**
     * @var list<string>
     */
    public const array CATEGORIES = ['ui', 'api', 'database', 'deploy'];

    /**
     * @var list<string>
     */
    public const array STATUSES = ['draft', 'ready', 'archived'];
}
