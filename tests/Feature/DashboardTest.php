<?php

namespace Tests\Feature;

use App\Models\Tenant\Event;
use App\Models\Tenant\Project;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('projects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('dsn');
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('type');
            $table->dateTime('occurred_at');
            $table->string('environment')->nullable();
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function test_dashboard_shows_tenant_project_and_event_totals(): void
    {
        $user = User::factory()->create();
        $firstProject = Project::query()->create([
            'name' => 'First project',
            'dsn' => 'tenant:first-project',
        ]);
        Project::query()->create([
            'name' => 'Second project',
            'dsn' => 'tenant:second-project',
        ]);
        Event::query()->create([
            'project_id' => $firstProject->id,
            'type' => 'exception',
            'occurred_at' => now(),
            'payload' => [],
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get('http://acme.aftermath.test/')
            ->assertOk()
            ->assertSee('Projects')
            ->assertSee('2')
            ->assertSee('Events')
            ->assertSee('1')
            ->assertSee(route('projects.index'))
            ->assertSee(route('docs.index'));
    }

    /**
     * @return array<class-string>
     */
    private function tenantMiddleware(): array
    {
        return [
            InitializeTenancyByDomain::class,
            PreventAccessFromCentralDomains::class,
            PreventRequestForgery::class,
        ];
    }
}
