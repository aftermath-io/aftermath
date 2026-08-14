<?php

namespace App\Handler;

use Junges\Kafka\Contracts\ConsumerMessage;
use App\Handler\EventHandler;

class ExceptionHandler implements EventHandler
{
    public function handle(array $message): void
    {

    }
}
