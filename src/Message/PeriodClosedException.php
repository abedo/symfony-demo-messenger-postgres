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

final class PeriodClosedException extends \RuntimeException
{
    public function __construct(string $period)
    {
        parent::__construct(\sprintf('Period "%s" is closed', $period));
    }
}
