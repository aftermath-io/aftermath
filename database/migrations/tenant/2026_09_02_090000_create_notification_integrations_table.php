<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_integrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('provider');
            $table->string('name');
            $table->text('webhook_url');
            $table->boolean('enabled')->default(true);
            $table->boolean('notify_on_exception_event')->default(false);
            $table->boolean('notify_on_new_issue')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_integrations');
    }
};
