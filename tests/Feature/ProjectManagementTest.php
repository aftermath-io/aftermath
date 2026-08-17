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

class ProjectManagementTest extends TestCase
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

    public function test_authenticated_users_can_manage_projects(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create([
            'name' => 'Existing project',
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get('http://acme.aftermath.test/projects')
            ->assertOk()
            ->assertSee('Existing project');

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get('http://acme.aftermath.test/projects/create')
            ->assertOk()
            ->assertSee('New project');

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->post('http://acme.aftermath.test/projects', [
                'name' => 'New project',
                'description' => 'A description',
            ])
            ->assertRedirect();

        $createdProject = Project::query()->where('name', 'New project')->firstOrFail();

        $this->assertStringEndsWith(':'.$createdProject->id, $createdProject->dsn);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$createdProject->id}")
            ->assertOk()
            ->assertSee('A description')
            ->assertSee($createdProject->dsn)
            ->assertSee('Need help with the setup?')
            ->assertSee(route('docs.index'));

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->put("http://acme.aftermath.test/projects/{$createdProject->id}", [
                'name' => 'Renamed project',
                'description' => '',
            ])
            ->assertRedirect("http://acme.aftermath.test/projects/{$createdProject->id}");

        $this->assertDatabaseHas('projects', [
            'id' => $createdProject->id,
            'name' => 'Renamed project',
            'description' => null,
            'dsn' => $createdProject->dsn,
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->delete("http://acme.aftermath.test/projects/{$project->id}")
            ->assertRedirect('http://acme.aftermath.test/projects');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_project_description_must_fit_the_database_column(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->post('http://acme.aftermath.test/projects', [
                'name' => 'Project',
                'description' => str_repeat('a', 256),
            ])
            ->assertSessionHasErrors('description');
    }

    public function test_project_shows_its_exception_and_log_events(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $otherProject = Project::factory()->create();

        Event::query()->create([
            'project_id' => $project->id,
            'type' => 'exception',
            'occurred_at' => '2026-08-17 10:00:00',
            'environment' => 'production',
            'payload' => [
                'exception' => ['values' => [['message' => 'Exception event']]],
            ],
        ]);
        Event::query()->create([
            'project_id' => $project->id,
            'type' => 'log',
            'occurred_at' => '2026-08-17 11:00:00',
            'environment' => 'local',
            'payload' => [
                'level' => 'error',
                'log' => [
                    'formatted_message' => 'Log event',
                ],
                'metadata' => ['request_id' => 'abc-123'],
            ],
        ]);
        Event::query()->create([
            'project_id' => $otherProject->id,
            'type' => 'exception',
            'occurred_at' => '2026-08-17 12:00:00',
            'payload' => ['message' => 'Other project event'],
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}")
            ->assertOk()
            ->assertSee('Exceptions')
            ->assertSee('Log stream')
            ->assertSee('Exception event')
            ->assertSee('[2026-08-17 11:00:00] local.ERROR: Log event {"request_id":"abc-123"}')
            ->assertDontSee('Other project event');
    }

    public function test_project_exception_event_has_a_readable_detail_page(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $exception = Event::query()->create([
            'project_id' => $project->id,
            'type' => 'exception',
            'occurred_at' => '2026-08-17 10:00:00',
            'environment' => 'production',
            'payload' => [
                'exception' => [
                    'values' => [
                        [
                            'message' => 'Database connection failed',
                            'type' => 'PDOException',
                            'handled' => false,
                            'stacktrace' => [
                                [
                                    'module' => 'App\\Services\\Database',
                                    'function' => 'connect',
                                    'file' => '/var/www/app/Database.php',
                                    'line' => 42,
                                    'in_app' => true,
                                ],
                            ],
                        ],
                    ],
                ],
                'metadata' => [
                    'tags' => ['service' => 'orders'],
                ],
            ],
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/exceptions/{$exception->id}")
            ->assertOk()
            ->assertSee('Database connection failed')
            ->assertSee('/var/www/app/Database.php')
            ->assertSee('PDOException')
            ->assertSee('App\\Services\\Database')
            ->assertSee('connect')
            ->assertSee('service')
            ->assertSee('No');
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
