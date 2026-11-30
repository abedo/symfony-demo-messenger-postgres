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
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SmsNotificationHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(SmsNotification $message): void
    {
        // ... do some work - like sending an SMS message!
        $this->logger->info('MessageDebug', [
            'getContent' => $message->getContent(),
        ]);

        //        throw new \RuntimeException('test retry');
    }
}
