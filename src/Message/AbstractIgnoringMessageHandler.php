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
use Symfony\Contracts\Service\Attribute\Required;

/**
 * An ignored exception is logged and the handler ends successfully, so the message is acknowledged:
 * no retry and no trip to the failure transport. Any other exception is rethrown and Messenger retries it.
 */
abstract class AbstractIgnoringMessageHandler
{
    protected LoggerInterface $logger;

    #[Required]
    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    protected function runIgnoringExpectedFailures(callable $handling): void
    {
        try {
            $handling();
        } catch (\Throwable $throwable) {
            if (!$this->isIgnoredException($throwable)) {
                throw $throwable;
            }

            $this->logger->warning('Ignored exception, message will not be retried', [
                'exception' => $throwable,
            ]);
        }
    }

    protected function isIgnoredException(\Throwable $throwable): bool
    {
        return false;
    }
}
