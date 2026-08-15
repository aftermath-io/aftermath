<?php

namespace App\Models\Tenant\EventTypes;

use App\Models\Tenant\Event;
use App\Models\Tenant\Scopes\LogScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy(LogScope::class)]
class Log extends Event
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
