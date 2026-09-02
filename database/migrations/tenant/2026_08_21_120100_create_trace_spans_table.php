<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trace_spans', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('trace_id')->constrained('traces')->cascadeOnDelete();
            $table->uuid('parent_span_id')->nullable();
            $table->string('name');
            $table->string('kind');
            $table->string('status');
            $table->dateTime('started_at', 6);
            $table->dateTime('finished_at', 6)->nullable();
            $table->json('attributes')->nullable();
            $table->timestamps();

            $table->index(['trace_id', 'started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trace_spans');
    }
};
