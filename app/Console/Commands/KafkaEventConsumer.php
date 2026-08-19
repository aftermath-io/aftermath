<?php

namespace App\Console\Commands;

use App\Handler\ProcessIncomingEvent;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('kafka:consume-events')]
#[Description('Consume events from Kafka topic')]
class KafkaEventConsumer extends Command
{
    public function __construct(private readonly ProcessIncomingEvent $processIncomingEvent)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $consumer = Kafka::consumer([config('kafka.topic_events')], brokers: config('kafka.brokers'))
            ->withHandler(function ($message) {
                if (config('app.debug')) {
                    $this->info('Received message: ' . $message->getKey() . ' ' . $message->getBody());
                }

                $this->processIncomingEvent->handle($message->getKey(), json_decode($message->getBody(), true));
            })
            ->build();

        $this->info('Listening for messages on topic: ' . config('kafka.topic_events'));

        $consumer->consume();
    }
}
