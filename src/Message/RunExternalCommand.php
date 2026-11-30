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

class RunExternalCommand
{
    /**
     * @param array<string, mixed> $arguments
     */
    public function __construct(
        public string $commandName,
        public array $arguments = [],
    ) {
    }
}
