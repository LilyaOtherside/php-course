<?php

namespace App\Commands\Migrations;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('migrations:create', 'Create a migration file')]
class Create extends Base
{
    private const string TEMPLATE = <<<EOL
    <?php

    return new class implements \App\Commands\Migrations\Contracts\Migration {
        public function up(): string
        {
            return '';
        }
    
        public function down(): string
        {
            return '';
        }
    };
    EOL;


    protected function configure(): void
    {
        $this->addArgument('name', InputArgument::REQUIRED, 'The name of the migration file');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (!file_exists(static::MIGRATIONS_DIR)) {
            mkdir(static::MIGRATIONS_DIR, recursive: true);
            $this->io->writeln('<info>Migrations directory was created</info>');
        }

        $fileName = date('Y_m_d_His') . '_' . $input->getArgument('name') . '.php';
        file_put_contents(static::MIGRATIONS_DIR . $fileName, self::TEMPLATE);
        $this->io->success("Migration '$fileName' was created");

        return self::SUCCESS;
    }
}
