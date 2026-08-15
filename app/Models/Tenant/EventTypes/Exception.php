<?php

namespace App\Models\Tenant\EventTypes;

use App\Models\Tenant\Event;
use App\Models\Tenant\Scopes\ExceptionScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

#[ScopedBy(ExceptionScope::class)]
class Exception extends Event
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
