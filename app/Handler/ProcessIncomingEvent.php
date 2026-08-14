<?php

namespace App\Handler;

use App\Enums\EventType;
use App\Handler\ExceptionHandler;
use Junges\Kafka\Contracts\ConsumerMessage;

class ProcessIncomingEvent
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly ExceptionHandler $exceptionHandler,
    ) {}

    /**
     * Handle the incoming event.
     */
    public function handle(array $message): void
    {
        $type = EventType::tryFrom($message['type'] ?? '');

        match ($type) {
            EventType::Exception => $this->exceptionHandler->handle($message),
        };
    }
}
