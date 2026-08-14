<?php

namespace App\Handler;

interface EventHandler
{
    public function handle(array $message): void;
}
