<?php

namespace Tests\Unit;

use App\Handler\ExceptionEventHandler;
use App\Services\ExceptionIssueGrouper;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class ExceptionEventHandlerTest extends TestCase
{
    public function test_it_normalizes_an_exception_payload_into_the_application_schema(): void
    {
        $method = new ReflectionMethod(ExceptionEventHandler::class, 'normalizePayload');
        $payload = $method->invoke(new ExceptionEventHandler(new ExceptionIssueGrouper), [
            'payload' => [
                'exception' => [
                    'values' => [[
                        'type' => 'RuntimeException',
                        'message' => 'Unable to process order',
                        'mechanism' => ['type' => 'generic', 'handled' => false],
                        'stacktrace' => [[
                            'file' => '/app/OrderProcessor.php',
                            'function' => 'process',
                            'line' => 34,
                            'unsupported' => 'not persisted',
                        ]],
                    ]],
                ],
                'level' => 'warning',
                'metadata' => [
                    'tags' => ['service' => 'orders'],
                ],
            ],
        ]);

        $this->assertSame([
            'level' => 'warning',
            'exception' => [
                'values' => [[
                    'type' => 'RuntimeException',
                    'message' => 'Unable to process order',
                    'mechanism' => ['type' => 'generic', 'handled' => false],
                    'handled' => false,
                    'stacktrace' => [[
                        'file' => '/app/OrderProcessor.php',
                        'function' => 'process',
                        'line' => 34,
                    ]],
                ]],
            ],
            'metadata' => ['tags' => ['service' => 'orders']],
        ], $payload);
    }

    public function test_it_normalizes_sdk_stacktrace_frames(): void
    {
        $method = new ReflectionMethod(ExceptionEventHandler::class, 'normalizePayload');
        $payload = $method->invoke(new ExceptionEventHandler(new ExceptionIssueGrouper), [
            'payload' => [
                'exception' => [
                    'values' => [[
                        'type' => 'RuntimeException',
                        'stacktrace' => [
                            'frames' => [[
                                'file' => '/app/OrderProcessor.php',
                                'function' => 'process',
                                'line' => 34,
                            ]],
                        ],
                    ]],
                ],
            ],
        ]);

        $this->assertSame([
            [
                'file' => '/app/OrderProcessor.php',
                'function' => 'process',
                'line' => 34,
            ],
        ], $payload['exception']['values'][0]['stacktrace']);
    }
}
