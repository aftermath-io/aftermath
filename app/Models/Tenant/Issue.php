<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Database\Factories\Tenant\IssueFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Issue extends Model
{
    /** @use HasFactory<IssueFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'project_id',
        'fingerprint',
        'title',
        'type',
        'first_seen_at',
        'last_seen_at',
        'events_count',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return HasMany<Event, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * @return HasOne<Event, $this>
     */
    public function latestEvent(): HasOne
    {
        return $this->hasOne(Event::class)->latestOfMany('occurred_at');
    }
}
