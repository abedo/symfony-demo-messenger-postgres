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
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Messenger\RunCommandMessage;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'app:external-command',
    description: 'Dispatches RunCommandMessage, so a console command runs in the messenger worker',
)]
class ExternalCommand extends Command
{
    private SymfonyStyle $io;

    public function __construct(
        private readonly MessageBusInterface $bus,
    ) {
        parent::__construct();
    }

    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        $this->io = new SymfonyStyle($input, $output);
    }

    public function __invoke(): int
    {
        // handled by Symfony's RunCommandMessageHandler in the worker (messenger:consume async)
        // throwOnFailure (default true): non-zero exit code throws RunCommandFailedException, so the message is retried
        $this->bus->dispatch(new RunCommandMessage('messenger:stats'));

        $this->io->title('ExternalCommand');

        return Command::SUCCESS;
    }
}
