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
            ->assertSee(route('docs.laravel'), false);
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
}
