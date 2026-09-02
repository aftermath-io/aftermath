<?php

namespace Tests\Feature;

use App\Models\Tenant\Event;
use App\Models\Tenant\Issue;
use App\Models\Tenant\NotificationIntegration;
use App\Models\Tenant\Project;
use App\Models\User;
use App\Services\NotificationDelivery;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Tests\TestCase;

class NotificationIntegrationTest extends TestCase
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

    public function test_tenant_users_can_manage_encrypted_notification_destinations(): void
    {
        $user = User::factory()->create();
        $project = Project::query()->create([
            'name' => 'Storefront',
            'dsn' => 'tenant:storefront',
        ]);
        $webhookUrl = 'https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXXXXXXXXXXXXXX';

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get("http://acme.aftermath.test/projects/{$project->id}/notifications")
            ->assertOk()
            ->assertSee('Notification settings')
            ->assertSee(route('docs.slack'), false)
            ->assertSee(route('docs.teams'), false)
            ->assertSee('Notify for every exception event')
            ->assertSee('Notify when a new issue is created');

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->post("http://acme.aftermath.test/projects/{$project->id}/notifications", [
                'provider' => 'slack',
                'name' => 'Production alerts',
                'webhook_url' => $webhookUrl,
                'enabled' => true,
                'notify_on_exception_event' => true,
                'notify_on_new_issue' => true,
            ])
            ->assertRedirect("http://acme.aftermath.test/projects/{$project->id}/notifications")
            ->assertSessionHasNoErrors();

        $integration = NotificationIntegration::query()->sole();

        $this->assertNotSame($webhookUrl, $integration->getRawOriginal('webhook_url'));
        $this->assertSame($webhookUrl, $integration->webhook_url);

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->get('http://acme.aftermath.test/notifications')
            ->assertOk()
            ->assertSee('Production alerts')
            ->assertSee('Storefront')
            ->assertSee(route('projects.notifications.index', $project));

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->put("http://acme.aftermath.test/projects/{$project->id}/notifications/{$integration->id}", [
                'provider' => 'slack',
                'name' => 'Production exceptions',
                'webhook_url' => '',
                'notify_on_new_issue' => true,
            ])
            ->assertRedirect("http://acme.aftermath.test/projects/{$project->id}/notifications")
            ->assertSessionHasNoErrors();

        $integration->refresh();

        $this->assertDatabaseHas('notification_integrations', [
            'id' => $integration->id,
            'project_id' => $project->id,
            'name' => 'Production exceptions',
            'enabled' => false,
            'notify_on_exception_event' => false,
        ]);
        $this->assertSame($webhookUrl, $integration->webhook_url);
        $this->assertFalse($integration->enabled, 'The integration should be disabled.');
        $this->assertFalse($integration->notify_on_exception_event, 'Event notifications should be disabled.');
        $this->assertTrue($integration->notify_on_new_issue, 'New issue notifications should remain enabled.');
    }

    public function test_notification_webhook_urls_must_match_the_selected_provider(): void
    {
        $user = User::factory()->create();
        $project = Project::query()->create([
            'name' => 'Storefront',
            'dsn' => 'tenant:storefront',
        ]);
        $invalidWebhookUrl = 'https://example.com/webhook';

        $this->actingAs($user)
            ->withoutMiddleware($this->tenantMiddleware())
            ->from("http://acme.aftermath.test/projects/{$project->id}/notifications")
            ->post("http://acme.aftermath.test/projects/{$project->id}/notifications", [
                'provider' => 'slack',
                'name' => 'Production alerts',
                'webhook_url' => $invalidWebhookUrl,
                'enabled' => true,
                'notify_on_exception_event' => true,
                'notify_on_new_issue' => false,
            ])
            ->assertRedirect("http://acme.aftermath.test/projects/{$project->id}/notifications");

        $this->assertDatabaseCount('notification_integrations', 0);
    }

    public function test_it_delivers_provider_specific_event_and_issue_notifications(): void
    {
        Http::fake();
        $integration = new NotificationIntegration([
            'provider' => 'slack',
            'name' => 'Production alerts',
            'webhook_url' => 'https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXXXXXXXXXXXXXX',
        ]);
        $project = new Project(['name' => 'Storefront']);
        $event = new Event([
            'name' => 'Database connection failed',
            'environment' => 'production',
            'occurred_at' => '2026-09-02 08:00:00',
        ]);
        $issue = new Issue([
            'title' => 'Database connection failed',
            'type' => 'PDOException',
        ]);

        app(NotificationDelivery::class)->send($integration, 'new_issue', $project, $event, $issue);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXXXXXXXXXXXXXX'
                && $request['text'] === 'New issue: Database connection failed'
                && $request['blocks'][1]['type'] === 'section';
        });
    }

    public function test_it_delivers_microsoft_teams_notifications(): void
    {
        Http::fake();
        $integration = new NotificationIntegration([
            'provider' => 'teams',
            'name' => 'Operations alerts',
            'webhook_url' => 'https://tenant.webhook.office.com/webhookb2/00000000-0000-0000-0000-000000000000',
        ]);
        $project = new Project(['name' => 'Storefront']);
        $event = new Event([
            'name' => 'Database connection failed',
            'environment' => 'production',
            'occurred_at' => '2026-09-02 08:00:00',
        ]);

        app(NotificationDelivery::class)->send($integration, 'exception_event', $project, $event, null);

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://tenant.webhook.office.com/webhookb2/00000000-0000-0000-0000-000000000000'
                && $request['@type'] === 'MessageCard'
                && $request['title'] === 'Exception event: Database connection failed';
        });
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
