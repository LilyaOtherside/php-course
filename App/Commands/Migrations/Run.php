<?php

namespace App\Commands\Migrations;

use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('migrations:run', 'Run migrations')]
class Run extends Base
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        # 1 - Check and create `migrations` table (id | name | batch)
        $this->createMigrationsTable();
        $this->io->writeln('<info>- Migrations table checked.</info>');
        # 2 - Scan migrations dir
        # 2.1 - skip existing migrations (compare with `migrations` table values)
        $pending = $this->pendingMigrations();

        if (empty($pending['list'])) {
            $this->io->writeln('<info>Nothing to migrate</info>');
            return self::SUCCESS;
        }
        # 3 - run migrations
        $this->runMigrations($pending['list'], $pending['batch']);
        $this->io->writeln('<info>All done.</info>');

        return self::SUCCESS;
    }

    private function runMigrations(array $files, int $batch): void
    {
        foreach($files as $fileName) {
            $name = preg_replace('/^[\d_]+|\.php$/', '', $fileName);
            $this->io->writeln('<info>- Running migration: ' . $fileName . '</info>');

            $obj = require static::MIGRATIONS_DIR . $fileName;
            $script = $obj->up();

            if (empty($script)) {
                $this->io->warning("<info>Empty script, skipping: $name</info>");
                continue;
            }

            db()->prepare($script)->execute();
            $this->recordMigration($fileName, $batch);
            $this->io->writeln('<info>-- Migrated: ' . $fileName . '</info>');
        }
    }

    private function recordMigration(string $fileName, int $batch): void
    {
        $query = db()->prepare("INSERT INTO migrations (migration, batch) VALUES (:migration, :batch)");
        $query->bindValue(':migration', $fileName);
        $query->bindValue(':batch', $batch);
        $query->execute();
    }

    private function pendingMigrations(): array
    {
        $all = array_values(array_diff(scandir(static::MIGRATIONS_DIR), ['.', '..']));
        $ranMigrations = $this->getRanMigrations();

        return [
            'list' => array_values(array_diff($all, $ranMigrations['list'])),
            'batch' => $ranMigrations['batch'] + 1,
        ];
    }

    private function getRanMigrations(): array
    {
        $query = db()->prepare('SELECT migration, batch FROM migrations ORDER BY batch');
        $query->execute();

        return array_reduce(
            $query->fetchAll(),
            function (array $result, array $item) {
                $result['list'][] = $item['migration'];
                $result['batch'] = $item['batch'];

                return $result;
            },
            ['list' => [], 'batch' => 0]
        );
    }

    private function createMigrationsTable(): void
    {
        $result = db()
            ->prepare('
               CREATE TABLE IF NOT EXISTS migrations (
                   id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                   migration VARCHAR(255) NOT NULL UNIQUE,
                   batch SMALLINT UNSIGNED NOT NULL
               );
            ')
            ->execute();

        if (!$result) {
            throw new RuntimeException('Failed to create migrations table.');
        }
    }
}
