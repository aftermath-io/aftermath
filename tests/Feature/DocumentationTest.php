<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocumentationTest extends TestCase
{
    public function test_documentation_index_is_available_on_a_central_domain(): void
    {
        $response = $this
            ->withoutVite()
            ->get('http://localhost/docs');

        $response
            ->assertOk()
            ->assertSee('Get started with Aftermath')
            ->assertSee(route('docs.laravel'), false)
            ->assertSee(route('docs.slack'), false)
            ->assertSee(route('docs.teams'), false);
    }

    public function test_laravel_integration_documentation_is_available_on_a_central_domain(): void
    {
        $response = $this
            ->withoutVite()
            ->get('http://localhost/docs/laravel');

        $response
            ->assertOk()
            ->assertSee('Aftermath for Laravel')
            ->assertSee('composer require aftermath/aftermath-laravel')
            ->assertSee('Aftermath::handles($exceptions)', false);
    }

    public function test_notification_documentation_is_available_on_a_central_domain(): void
    {
        $this
            ->withoutVite()
            ->get('http://localhost/docs/slack-notifications')
            ->assertOk()
            ->assertSee('Set up Slack notifications')
            ->assertSee('Incoming Webhooks');

        $this
            ->withoutVite()
            ->get('http://localhost/docs/teams-notifications')
            ->assertOk()
            ->assertSee('Set up Microsoft Teams notifications')
            ->assertSee('Post to a channel when a webhook request is received');
    }
}
