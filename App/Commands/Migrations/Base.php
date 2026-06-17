<?php

namespace App\Commands\Migrations;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

abstract class Base extends Command
{
    protected SymfonyStyle $io;
    protected const string MIGRATIONS_DIR = BASE_DIR . '/database/migrations/';

    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        $this->io = new SymfonyStyle($input, $output);
    }

    protected function parseName(string $name): string
    {
        return preg_replace('/^[\d_]+|\.php$/', '', $name);
    }
}
