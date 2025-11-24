<?php
namespace App\EventListener;

use App\Attribute\Loggable;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;

class ControllerLoggingListener
{

    public function __construct(private LoggerInterface $logger)
    {
    }

    public function onKernelController(ControllerEvent $event): void
    {
        $c = $event->getController();

        if (is_array($c)) {
            $reflectionController = new \ReflectionClass($c[0]);
            $reflectionMethod = $reflectionController->getMethod($c[1]);

            $attributes = $reflectionMethod->getAttributes(Loggable::class);
            if (empty($attributes)) {
                $attributes = $reflectionController->getAttributes(Loggable::class);
            }

            if (!empty($attributes)) {
                $this->logger->info('Controller appelé :', [
                    'controller' => $c[0],
                    'method' => $c[1]
                ]);
            }
        }
    }
}
