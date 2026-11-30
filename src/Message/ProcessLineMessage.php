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

class ProcessLineMessage
{
    public function __construct(
        private string $paymentTransactionId,
        private string $amount = '0',
    ) {
    }

    public function getPaymentTransactionId(): string
    {
        return $this->paymentTransactionId;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }
}
