<?php

namespace App\Commands\Routes;

use Core\Router;
use ReflectionClass;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'route:list',
    description: 'List all registered routes',
)]
class RouteList extends Command
{
    protected function configure(): void
    {
        $this->addOption('group', 'g', InputOption::VALUE_OPTIONAL, 'Filter by group: Web or Api');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        require_once BASE_DIR . '/routes/web.php';
        require_once BASE_DIR . '/routes/api.php';

        $prop = new ReflectionClass(Router::class)->getProperty('routes');
        $routes = $prop->getValue(Router::getInstance());

        $filterGroup = $input->getOption('group');

        $rows = [];

        foreach ($routes as $group => $httpMethods) {
            if ($filterGroup && strcasecmp($group, $filterGroup) !== 0) {
                continue;
            }
            foreach ($httpMethods as $httpMethod => $groupRoutes) {
                foreach ($groupRoutes as $regex => $params) {
                    $rows[] = [
                        $group,
                        $httpMethod,
                        $this->regexToUri($regex),
                        str_replace('App\\Controllers\\', '', $params['controller']),
                        $params['action'] ?? '__invoke',
                        implode(', ', $params['middlewares'] ?? []),
                    ];
                }
            }
        }

        $io->table(
            ['Group', 'Method', 'URI', 'Controller', 'Action', 'Middlewares'],
            $rows
        );

        return self::SUCCESS;
    }

    private function regexToUri(string $regex): string
    {
        $uri = preg_replace(['/^\/\^/', '/\$\/i$/'], '', $regex);
        $uri = str_replace('\\/', '/', $uri);
        $uri = preg_replace('/\(\?P<(\w+)>[^)]+\)/', '{$1}', $uri);
        return $uri ?: '/';
    }
}
