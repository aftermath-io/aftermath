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
        $consumer = Kafka::consumer([config('kafka.topic_traces')], brokers: config('kafka.brokers'))
            ->withHandler(function ($message) {
                if (config('app.debug')) {
                    $this->info('Received message: '.$message->getKey().' '.$message->getBody());
                }

                $body = json_decode($message->getBody(), true);
                if (! is_array($body)) {
                    logger()->warning('Invalid trace message body received', [
                        'dsn' => $message->getKey(),
                        'body' => $message->getBody(),
                    ]);

                    return;
                }

                $this->processIncomingTrace->handle($message->getKey(), $body);
            })
            ->build();

        $this->info('Listening for messages on topic: ' . config('kafka.topic_traces'));

        $consumer->consume();
    }
}
