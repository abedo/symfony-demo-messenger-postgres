<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Message\Middleware;

use App\Message\Stamp\BatchStamp;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

class BatchTrackingMiddleware implements MiddlewareInterface
{
    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        // 1. Pozwól wiadomości się przetworzyć (wykonaj handler)
        try {
            $envelope = $stack->next()->handle($envelope, $stack);
        } finally {
            // 2. Po zakończeniu (sukces lub błąd), sprawdź czy jest BatchStamp
            $batchStamp = $envelope->last(BatchStamp::class);

            if ($batchStamp) {
                //                $this->repository->incrementAndCheckFinished($batchStamp->batchId);
            }
        }

        return $envelope;
    }
}
