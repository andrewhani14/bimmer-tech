<?php

namespace App\Command;

use App\Entity\SoftwareVersion;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    name: 'app:load-software-versions',
    description: 'Loads data/softwareversions.json into the database (preserves order for matching).',
)]
final class LoadSoftwareVersionsCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('file', 'f', InputOption::VALUE_REQUIRED, 'Path to JSON (default: data/softwareversions.json)');
        $this->addOption('force', null, InputOption::VALUE_NONE, 'Delete existing software_version rows before loading');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $file = $input->getOption('file') ?? $this->projectDir.'/data/softwareversions.json';
        if (!is_file($file)) {
            $io->error(sprintf('File not found: %s', $file));

            return Command::FAILURE;
        }

        $raw = file_get_contents($file);
        if (false === $raw) {
            $io->error('Could not read file.');

            return Command::FAILURE;
        }

        $data = json_decode($raw, true);
        if (!\is_array($data)) {
            $io->error('Invalid JSON.');

            return Command::FAILURE;
        }

        if ($input->getOption('force')) {
            $this->entityManager->createQuery('DELETE FROM App\Entity\SoftwareVersion')->execute();
        }

        $sortOrder = 0;
        foreach ($data as $row) {
            if (!\is_array($row)) {
                continue;
            }
            ++$sortOrder;
            $entity = new SoftwareVersion();
            $entity->setSortOrder($sortOrder);
            $entity->setName((string) ($row['name'] ?? ''));
            $entity->setSystemVersion((string) ($row['system_version'] ?? ''));
            $entity->setSystemVersionAlt((string) ($row['system_version_alt'] ?? ''));
            $entity->setLink('' === (string) ($row['link'] ?? '') ? null : (string) $row['link']);
            $entity->setSt('' === (string) ($row['st'] ?? '') ? null : (string) $row['st']);
            $entity->setGd('' === (string) ($row['gd'] ?? '') ? null : (string) $row['gd']);
            $entity->setLatest(!empty($row['latest']));
            $this->entityManager->persist($entity);
        }

        $this->entityManager->flush();
        $io->success(sprintf('Loaded %d software version row(s).', $sortOrder));

        return Command::SUCCESS;
    }
}
