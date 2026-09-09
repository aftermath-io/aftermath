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
            ]);
        }

        $consumer = Kafka::consumer(
            [config('kafka.topic_events')],
            brokers: config('kafka.brokers'),
        )
            ->withConsumerGroupId(
                config('kafka.consumer_group_id', 'group')
            )
            ->withConfigOptions($options)
            ->withHandler(function ($message) {
                if (config('app.debug')) {
                    $this->info(
                        'Received message: '
                        . $message->getKey()
                        . ' '
                        . $message->getBody()
                    );
                }

                $this->processIncomingEvent->handle(
                    $message->getKey(),
                    json_decode($message->getBody(), true),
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
