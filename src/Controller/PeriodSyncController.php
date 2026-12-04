<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Controller;

use App\Message\PeriodSyncMessage;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

final class PeriodSyncController extends AbstractController
{
    #[Route('/period/sync/{period}', name: 'app_period_sync')]
    public function index(string $period, MessageBusInterface $bus): Response
    {
        $bus->dispatch(new PeriodSyncMessage($period));

        return new Response('', Response::HTTP_OK);
    }
}
