<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\Issue;

final readonly class GroupedIssue
{
    public function __construct(
        public Issue $issue,
        public bool $wasCreated,
    ) {}
}
