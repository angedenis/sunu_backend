<?php

// src/EventSubscriber/CustomResponseSubscriber.php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class CustomResponseSubscriber implements EventSubscriberInterface
{
    public function onKernelView(ViewEvent $event): void
    {
        $result = $event->getControllerResult();
        $context = $event->getContext();
        
        if (is_array($result) && isset($result['hydra:member'])) {
            $result['data'] = $result['hydra:member'];
            unset($result['hydra:member']);
            $event->setControllerResult($result);
        }
        
        // Add other customizations as needed
        
        // You can dynamically set the custom label based on conditions
        $context->setAttribute('custom_label', 'data');
    }
    
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::VIEW => 'onKernelView',
        ];
    }
}
