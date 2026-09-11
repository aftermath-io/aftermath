<?php

namespace Tests\Feature;

use App\Models\Tenant\Event;
use App\Models\Tenant\Issue;
use App\Models\Tenant\Project;
use App\Models\Tenant\Trace;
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
            $table->uuid('trace_id')->nullable();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('issue_id')->nullable();
            $table->string('name');
            $table->string('type');
            $table->dateTime('occurred_at');
            $table->string('environment')->nullable();
            $table->json('payload');
            $table->timestamps();
        });

        Schema::create('issues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('fingerprint', 64);
            $table->string('title');
            $table->string('type');
            $table->dateTime('first_seen_at');
            $table->dateTime('last_seen_at');
            $table->unsignedBigInteger('events_count')->default(0);
            $table->timestamps();
        });

        Schema::create('traces', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->dateTime('started_at', 6);
            $table->timestamps();
        });

        Schema::create('trace_spans', function (Blueprint $table) {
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
            ->assertSee('Notifications')
            ->assertDontSee('Configure notifications')
            ->assertSee(route('projects.notifications.index', $createdProject))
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

    public function test_project_shows_its_issues_and_log_events(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $otherProject = Project::factory()->create();
        $emptyProject = Project::factory()->create();

        $issue = Issue::query()->create([
            'project_id' => $project->id,
            'fingerprint' => str_repeat('a', 64),
            'title' => 'Exception event',
            'type' => 'RuntimeException',
            'first_seen_at' => '2026-08-17 10:00:00',
            'last_seen_at' => '2026-08-17 10:00:00',
            'events_count' => 1,
        ]);
        Event::query()->create([
            'project_id' => $project->id,
            'issue_id' => $issue->id,
            'name' => 'Exception event',
            'type' => 'exception',
            'occurred_at' => '2026-08-17 10:00:00',
            'environment' => 'production',
            'payload' => ['exception' => ['values' => [[
                'message' => 'Exception event',
                'stacktrace' => [[
                    'file' => '/var/www/app/Exception.php',
                    'line' => 42,
                    'in_app' => true,
                ]],
            ]]]],
        ]);
        Event::query()->create([
            'project_id' => $project->id,
            'name' => 'Log event',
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
            'name' => 'Other project event',
            'type' => 'exception',
            'occurred_at' => '2026-08-17 12:00:00',
            'payload' => ['message' => 'Other project event'],
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}")
            ->assertOk()
            ->assertSee('Issues')
            ->assertSee('Exception event')
            ->assertSee('/var/www/app/Exception.php:42')
            ->assertSee('Log stream')
            ->assertSee('View issues')
            ->assertSee('Notifications')
            ->assertSee('Tracing')
            ->assertSee(route('projects.traces.index', $project))
            ->assertDontSee('View traces')
            ->assertDontSee('Configure notifications')
            ->assertSee('[2026-08-17 11:00:00] local.ERROR: Log event {"request_id":"abc-123"}')
            ->assertDontSee('Other project event');

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$emptyProject->id}")
            ->assertOk()
            ->assertSee('Data source name')
            ->assertSee($emptyProject->dsn);
    }

    public function test_project_issues_show_their_exception_events(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $issue = Issue::query()->create([
            'project_id' => $project->id,
            'fingerprint' => str_repeat('b', 64),
            'title' => 'Database connection failed',
            'type' => 'PDOException',
            'first_seen_at' => '2026-08-17 10:00:00',
            'last_seen_at' => '2026-08-17 11:00:00',
            'events_count' => 2,
        ]);
        $event = Event::query()->create([
            'trace_id' => '018f593f-2f4d-7d0e-9a15-038976f3a476',
            'project_id' => $project->id,
            'issue_id' => $issue->id,
            'name' => 'Database connection failed',
            'type' => 'exception',
            'occurred_at' => '2026-08-17 11:00:00',
            'environment' => 'production',
            'payload' => ['exception' => ['values' => [[
                'message' => 'Database connection failed',
                'stacktrace' => [[
                    'module' => 'App\\Services\\Database',
                    'function' => 'connect',
                    'file' => '/var/www/app/Database.php',
                    'line' => 42,
                    'in_app' => true,
                ]],
            ]]]],
        ]);
        $trace = Trace::query()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a476',
            'project_id' => $project->id,
            'started_at' => '2026-08-17 10:59:59.000000',
        ]);
        $trace->spans()->createMany([
            [
                'id' => '018f593f-2f4d-7d0e-9a15-038976f3a477',
                'name' => 'GET /orders',
                'kind' => 'server',
                'status' => 'ok',
                'started_at' => '2026-08-17 10:59:59.000000',
                'finished_at' => '2026-08-17 11:00:00.100000',
                'attributes' => ['http.request.method' => 'GET'],
            ],
            [
                'id' => '018f593f-2f4d-7d0e-9a15-038976f3a478',
                'parent_span_id' => '018f593f-2f4d-7d0e-9a15-038976f3a477',
                'name' => 'SELECT orders',
                'kind' => 'client',
                'status' => 'error',
                'started_at' => '2026-08-17 10:59:59.050000',
                'finished_at' => '2026-08-17 11:00:00.090000',
                'attributes' => ['db.system' => 'mysql'],
            ],
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/issues")
            ->assertOk()
            ->assertSee('Database connection failed')
            ->assertSee('2 events');

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/issues/{$issue->id}")
            ->assertOk()
            ->assertSee('Database connection failed')
            ->assertSee('2 events')
            ->assertSee('/var/www/app/Database.php')
            ->assertSee('App\\Services\\Database')
            ->assertSee('connect')
            ->assertSee('Breadcrumbs')
            ->assertSee('GET /orders')
            ->assertSee('SELECT orders')
            ->assertSee('http.request.method')
            ->assertSee('db.system')
            ->assertSee('bg-red-100')
            ->assertSee(route('projects.issues.events.index', [$project, $issue]));

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/issues/{$issue->id}/events")
            ->assertOk()
            ->assertSee('Exception events')
            ->assertSee(route('projects.exceptions.show', [$project, $event]));
    }

    public function test_project_exception_event_has_a_readable_detail_page(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $exception = Event::query()->create([
            'trace_id' => '018f593f-2f4d-7d0e-9a15-038976f3a479',
            'project_id' => $project->id,
            'name' => 'Database connection failed',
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
        $trace = Trace::query()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a479',
            'project_id' => $project->id,
            'started_at' => '2026-08-17 10:00:00.000000',
        ]);
        $trace->spans()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a480',
            'name' => 'Handle request',
            'kind' => 'server',
            'status' => 'error',
            'started_at' => '2026-08-17 10:00:00.000000',
            'finished_at' => '2026-08-17 10:00:00.100000',
            'attributes' => ['http.request.method' => 'GET'],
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
            ->assertSee('No')
            ->assertSee('Breadcrumbs')
            ->assertSee('Handle request')
            ->assertSee('http.request.method')
            ->assertSee('bg-red-100');
    }

    public function test_project_traces_are_shown_as_a_waterfall(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $otherProject = Project::factory()->create();
        $trace = Trace::query()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a471',
            'project_id' => $project->id,
            'started_at' => '2026-08-21 10:00:00.000000',
        ]);

        $trace->spans()->createMany([
            [
                'id' => '018f593f-2f4d-7d0e-9a15-038976f3a472',
                'name' => 'GET /orders',
                'kind' => 'server',
                'status' => 'ok',
                'started_at' => '2026-08-21 10:00:00.000000',
                'finished_at' => '2026-08-21 10:00:00.450000',
            ],
            [
                'id' => '018f593f-2f4d-7d0e-9a15-038976f3a473',
                'parent_span_id' => '018f593f-2f4d-7d0e-9a15-038976f3a472',
                'name' => 'SELECT orders',
                'kind' => 'client',
                'status' => 'error',
                'started_at' => '2026-08-21 10:00:00.050000',
                'finished_at' => '2026-08-21 10:00:00.383000',
            ],
        ]);
        Trace::query()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a474',
            'project_id' => $otherProject->id,
            'started_at' => '2026-08-21 11:00:00.000000',
        ])->spans()->create([
            'id' => '018f593f-2f4d-7d0e-9a15-038976f3a475',
            'name' => 'Other project span',
            'kind' => 'server',
            'status' => 'ok',
            'started_at' => '2026-08-21 11:00:00.000000',
        ]);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}")
            ->assertOk()
            ->assertSee('Tracing')
            ->assertSee(route('projects.traces.index', $project));

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/traces")
            ->assertOk()
            ->assertSee('GET /orders')
            ->assertSee('SELECT orders')
            ->assertSee('Error')
            ->assertSee('450.0 ms')
            ->assertDontSee('Other project span');
    }

    public function test_exception_events_retain_trace_ids_before_the_trace_exists(): void
    {
        $project = Project::factory()->create();
        $traceId = '018f593f-2f4d-7d0e-9a15-038976f3a476';

        $event = Event::query()->create([
            'trace_id' => $traceId,
            'project_id' => $project->id,
            'type' => 'exception',
            'name' => 'Database connection failed',
            'occurred_at' => '2026-08-21 10:00:00',
            'payload' => [],
        ]);

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'trace_id' => $traceId,
        ]);
        $this->assertNull($event->trace);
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
