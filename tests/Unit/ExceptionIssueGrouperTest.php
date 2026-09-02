<?php

namespace Tests\Unit;

use App\Services\ExceptionIssueGrouper;
use PHPUnit\Framework\TestCase;

class ExceptionIssueGrouperTest extends TestCase
{
    public function test_it_groups_exceptions_with_the_same_type_and_application_frame(): void
    {
        $grouper = new ExceptionIssueGrouper;

        $first = $grouper->fingerprint([
            'type' => 'RuntimeException',
            'message' => 'Order 1001 could not be processed',
            'stacktrace' => [
                ['file' => '/vendor/framework.php', 'function' => 'run'],
                ['file' => '/app/OrderProcessor.php', 'function' => 'process', 'in_app' => true],
            ],
        ]);
        $second = $grouper->fingerprint([
            'type' => 'RuntimeException',
            'message' => 'Order 2002 could not be processed',
            'stacktrace' => [
                ['file' => '/vendor/framework.php', 'function' => 'run'],
                ['file' => '/app/OrderProcessor.php', 'function' => 'process', 'in_app' => true],
            ],
        ]);

        $this->assertSame($first, $second);
    }

    public function test_it_separates_exceptions_from_different_application_frames(): void
    {
        $grouper = new ExceptionIssueGrouper;

        $first = $grouper->fingerprint([
            'type' => 'RuntimeException',
            'stacktrace' => [['file' => '/app/OrderProcessor.php', 'function' => 'process', 'in_app' => true]],
        ]);
        $second = $grouper->fingerprint([
            'type' => 'RuntimeException',
            'stacktrace' => [['file' => '/app/PaymentProcessor.php', 'function' => 'charge', 'in_app' => true]],
        ]);

        $this->assertNotSame($first, $second);
    }
}
