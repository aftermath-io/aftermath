<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TraceSpan extends Model
{
    use HasUuids;

    protected $dateFormat = 'Y-m-d H:i:s.u';

    protected $fillable = [
        'id',
        'trace_id',
        'parent_span_id',
        'name',
        'kind',
        'status',
        'started_at',
        'finished_at',
        'attributes',
    ];

    protected function casts(): array
    {
        return [
            'attributes' => 'array',
            'finished_at' => 'datetime',
            'started_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Trace, $this>
     */
    public function trace(): BelongsTo
    {
        return $this->belongsTo(Trace::class);
    }
}
