<?php

namespace App\Commands;

use Database\seeders\ContentSeeder;
use Seeders\Setup\AdminSeeder;
use Seeders\Setup\RolesSeeder;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('seed', 'Seed the database')]
class Seed extends Command
{
    protected array $setup = [
        RolesSeeder::class,
        AdminSeeder::class
    ];

    protected function configure(): void
    {
        $this->addArgument('seeder', InputArgument::OPTIONAL, 'Seeder class name (e.g. ContentSeeder) or "setup"');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $seed = $input->getArgument('seeder');

        if ($seed === 'setup') {
            $output->writeln('<info>Seeding setup seeds</info>');

            foreach ($this->setup as $class) {
                container()->call([$class, 'run']);
            }

            return self::SUCCESS;
        } else {
            container()->call([ContentSeeder::class, 'run']);
        }

        return self::SUCCESS;
    }
}
