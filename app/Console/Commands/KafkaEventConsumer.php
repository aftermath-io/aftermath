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
        $options = [
            'security.protocol' => config('kafka.securityProtocol', 'PLAINTEXT'),
        ];

        if (config('kafka.securityProtocol') === 'SASL_SSL') {
            $options = array_merge($options, [
                'sasl.mechanisms' => config('kafka.sasl.mechanisms'),
                'sasl.username' => config('kafka.sasl.username'),
                'sasl.password' => config('kafka.sasl.password'),
                'metadata.max.age.ms' => '180000',
                'socket.keepalive.enable' => 'true',
            ]);
        }

        $consumer = Kafka::consumer(
            [config('kafka.topic_events')],
            brokers: config('kafka.brokers'),
        )
            ->withOptions($options)
            ->withHandler(function ($message) {
                // if (config('app.debug')) {
                    $this->info('Received message: ' . $message->getKey() . ' ' . (is_array($message->getBody()) ? json_encode($message->getBody()) : $message->getBody()));
                // }

                $this->processIncomingEvent->handle(
                    $message->getKey(),
                    is_array($message->getBody()) ? $message->getBody() : json_decode($message->getBody(), true),
                );
            })
            ->build();

        $this->info(
            'Listening for messages on topic: '
            . config('kafka.topic_events')
        );

        $consumer->consume();
    }
}
