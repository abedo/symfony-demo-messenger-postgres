<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Process\Messenger\RunProcessMessage;

#[AsCommand(
    name: 'app:external-process',
    description: 'Dispatches RunProcessMessage, so a system process runs in the messenger worker',
)]
class ExternalProcessCommand extends Command
{
    public function __construct(
        private readonly MessageBusInterface $bus,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
        parent::__construct();
    }

    public function __invoke(SymfonyStyle $io): int
    {
        // handled by Symfony's RunProcessMessageHandler in the worker (messenger:consume async)
        // the command is an array of arguments (no shell), so there is no escaping or injection to worry about
        // a failing process throws RunProcessFailedException, so the message is retried
        $this->bus->dispatch(new RunProcessMessage(['ls', '-la', 'var/log'], cwd: $this->projectDir));

        // for shell features (pipes, globs, redirects) use the shell variant, never with user input:
        // $this->bus->dispatch(RunProcessMessage::fromShellCommandline('rm -rf var/log/temp/*', cwd: $this->projectDir));

        $io->title('ExternalProcessCommand');

        return Command::SUCCESS;
    }
}
