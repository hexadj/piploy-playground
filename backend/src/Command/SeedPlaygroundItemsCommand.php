<?php

namespace App\Command;

use App\Entity\PlaygroundItem;
use App\Service\Playground\PlaygroundItemService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-playground',
    description: 'Insert demo Playground items when table is empty.',
)]
final class SeedPlaygroundItemsCommand extends Command
{
    public function __construct(
        private readonly PlaygroundItemService $playgroundItemService,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->playgroundItemService->countItems() > 0) {
            $io->writeln('Seed skipped: playground_items already populated.');

            return Command::SUCCESS;
        }

        $seedRows = [
            ['Design system audit', 'ui', 'ready', 88, true, 'Verify responsive cards and modal interactions.'],
            ['Axios retry strategy', 'api', 'draft', 62, true, 'Simulate flaky network and retry policy behavior.'],
            ['Migration baseline', 'database', 'ready', 91, true, 'Validate migration execution during cold start.'],
            ['Blue/green smoke test', 'deploy', 'ready', 84, true, 'Smoke flow after deployment switchover.'],
            ['Accessibility sweep', 'ui', 'draft', 58, false, 'Check keyboard focus order and color contrast.'],
            ['Error contract hardening', 'api', 'ready', 79, true, 'Ensure Problem JSON consistency on failures.'],
            ['Index usage review', 'database', 'archived', 47, false, 'Analyze slow query baseline metrics.'],
            ['Rollback rehearsal', 'deploy', 'draft', 64, true, 'Run controlled rollback in staging.'],
            ['Toast behavior matrix', 'ui', 'ready', 86, true, 'Confirm success/error/timeout notifications.'],
            ['Read model cache TTL', 'api', 'archived', 53, false, 'Evaluate stale data tolerance limits.'],
        ];

        $referenceTime = new \DateTimeImmutable('-10 days');
        foreach ($seedRows as $offset => [$title, $category, $status, $score, $isActive, $note]) {
            $item = new PlaygroundItem();
            $createdAt = $referenceTime->modify(sprintf('+%d days', $offset));
            $updatedAt = $createdAt->modify('+2 hours');

            $item
                ->setTitle($title)
                ->setCategory($category)
                ->setStatus($status)
                ->setScore($score)
                ->setIsActive($isActive)
                ->setNote($note)
                ->setCreatedAt($createdAt)
                ->setUpdatedAt($updatedAt);

            $this->entityManager->persist($item);
        }

        $this->entityManager->flush();

        $io->success('Seed completed with demo playground items.');

        return Command::SUCCESS;
    }
}
