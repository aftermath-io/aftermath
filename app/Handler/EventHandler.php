<?php

namespace App\Handler;
use App\Models\Tenant;
use App\Models\Tenant\Project;

interface EventHandler
{
    public function handle(Tenant $tenant, Project $project, array $message): void;
}
