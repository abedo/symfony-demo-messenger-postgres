<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Tests\Message;

use App\Message\PeriodSyncMessage;
use App\Message\PeriodSyncMessageHandler;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class PeriodSyncMessageHandlerTest extends TestCase
{
    public function testOpenPeriodIsHandled(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())->method('info');
        $logger->expects($this->never())->method('warning');

        $this->createHandler($logger)(new PeriodSyncMessage('open'));
    }

    public function testIgnoredExceptionIsLoggedAndNotRethrown(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())->method('warning');

        $this->createHandler($logger)(new PeriodSyncMessage(PeriodSyncMessageHandler::CLOSED_PERIOD));
    }

    public function testOtherExceptionIsRethrownSoMessengerRetries(): void
    {
        $logger = $this->createStub(LoggerInterface::class);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unexpected failure');

        $this->createHandler($logger)(new PeriodSyncMessage(PeriodSyncMessageHandler::BROKEN_PERIOD));
    }

    private function createHandler(LoggerInterface $logger): PeriodSyncMessageHandler
    {
        $handler = new PeriodSyncMessageHandler();
        $handler->setLogger($logger);

        return $handler;
    }
}
