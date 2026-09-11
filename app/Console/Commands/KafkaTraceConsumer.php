<?php

namespace App\Console\Commands;

use App\Handler\ProcessIncomingTrace;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Junges\Kafka\Facades\Kafka;

#[Signature('kafka:consume-traces')]
#[Description('Consume traces from Kafka topic')]
class KafkaTraceConsumer extends Command
{
    public function __construct(private readonly ProcessIncomingTrace $processIncomingTrace)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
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
            [config('kafka.topic_traces')],
            brokers: config('kafka.brokers'),
        )
            ->withOptions($options)
            ->withHandler(function ($message) {
                if (config('app.debug')) {
                    $this->info('Received message: ' . $message->getKey() . ' ' . (is_array($message->getBody()) ? json_encode($message->getBody()) : $message->getBody()));
                }

                $this->processIncomingTrace->handle(
                    $message->getKey(),
                    is_array($message->getBody()) ? $message->getBody() : json_decode($message->getBody(), true),
                );
            })
            ->build();

        $this->info(
            'Listening for messages on topic: '
            . config('kafka.topic_traces')
        );

        $consumer->consume();
    }
}
