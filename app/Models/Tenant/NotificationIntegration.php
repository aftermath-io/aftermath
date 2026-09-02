<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationIntegration extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'project_id',
        'provider',
        'name',
        'webhook_url',
        'enabled',
        'notify_on_exception_event',
        'notify_on_new_issue',
    ];

    protected $casts = [
        'webhook_url' => 'encrypted',
        'enabled' => 'boolean',
        'notify_on_exception_event' => 'boolean',
        'notify_on_new_issue' => 'boolean',
    ];

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
