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

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class PeriodSyncMessageHandler extends AbstractIgnoringMessageHandler
{
    public const string CLOSED_PERIOD = 'closed';

    public const string BROKEN_PERIOD = 'broken';

    public function __invoke(PeriodSyncMessage $message): void
    {
        $this->runIgnoringExpectedFailures(function () use ($message): void {
            match ($message->period) {
                self::CLOSED_PERIOD => throw new PeriodClosedException($message->period),
                self::BROKEN_PERIOD => throw new \RuntimeException('Unexpected failure, message will be retried'),
                default => $this->logger->info('MessageDebug', ['period' => $message->period]),
            };
        });
    }

    #[\Override]
    protected function isIgnoredException(\Throwable $throwable): bool
    {
        return $throwable instanceof PeriodClosedException;
    }
}
