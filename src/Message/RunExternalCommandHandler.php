<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Message;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class RunExternalCommandHandler
{
    public function __construct(
        private LoggerInterface $logger,
        private KernelInterface $kernel,
    ) {
    }

    public function __invoke(RunExternalCommand $message): void
    {
        $application = new Application($this->kernel);
        $application->setAutoExit(false);
        $application->setCatchExceptions(false);

        $input = new ArrayInput([
            'command' => $message->commandName,
        ]);

        $output = new BufferedOutput();

        try {
            $exitCode = $application->run($input, $output);
        } catch (\Throwable $throwable) {
            $this->logger->info('MessageDebug', [
                'commandName' => $message->commandName,
                'getMessage' => $throwable->getMessage(),
                'content' => $output->fetch(),
            ]);

            return;
        }

        $this->logger->info('MessageDebug', [
            'commandName' => $message->commandName,
            'exitCode' => $exitCode,
            'content' => $output->fetch(),
        ]);
    }
}
