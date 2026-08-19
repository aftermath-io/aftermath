<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;

#[Signature('kafka:consume-traces')]
#[Description('Consume traces from Kafka topic')]
class KafkaTraceConsumer extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $consumer = Kafka::consumer([config('kafka.topic_traces')], brokers: config('kafka.brokers'))
            ->withHandler(function ($message) {
                $this->info('Received message: ' . $message->getKey() . ' ' . $message->getBody());

            })
            ->build();

        $this->info('Listening for messages on topic: ' . config('kafka.topic_traces'));

        $consumer->consume();
    }
}
