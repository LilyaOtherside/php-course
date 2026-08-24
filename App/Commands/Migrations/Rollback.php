<?php

namespace App\Commands\Migrations;

use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('migrations:rollback', 'Rollback migrations')]
class Rollback extends Base
{

    protected function configure(): void
    {
        $this->addOption('steps', 's', InputOption::VALUE_OPTIONAL, 'Number of steps to rollback');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $steps = (int) $input->getOption('steps');
        $steps = max($steps, 1);

        for ($i = 0; $i < $steps; $i++) {
            $batch = $this->getLastBatch();

            if (empty($batch)) {
                $this->io->writeln('<error>Nothing to rollback</error>');
                break;
            }

            $ids = $this->rollBackBatch($batch);
            $this->deleteMigrationsRecords($ids);
        }

        return self::SUCCESS;
    }

    private function rollBackBatch(array $batch): array
    {
        $ids = [];

        foreach ($batch as $row) {
            $name = $this->parseName($row['migration']);
            $this->io->writeln('<info>- Rolling back ' . $name . '</info>');

            $obj = require static::MIGRATIONS_DIR . $row['migration'];
            $script = $obj->down();

            if (empty($script)) {
                $this->io->warning("<info>Empty script, skipping: $name</info>");
                continue;
            }

            db()->prepare($script)->execute();
            $ids[] = $row['id'];
        }

        return $ids;
    }

    private function deleteMigrationsRecords(array $ids): void
    {
        if (empty($ids)) {
            return;
        }

        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        db()->prepare('DELETE FROM migrations WHERE id IN (' . $placeholders . ')')->execute(array_values($ids));
    }

    private function getLastBatch(): array
    {
        return db()->query('
            SELECT id, migration
            FROM migrations
            WHERE batch IN (SELECT MAX(batch) FROM migrations)
            ORDER BY id DESC
        ')->fetchAll();
    }
}
