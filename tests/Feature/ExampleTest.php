<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_landing_page_explains_aftermath(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Error monitoring for your applications')
            ->assertSee('Aftermath captures exceptions and logs from your applications')
            ->assertSee('Start now')
            ->assertSee(route('register.create'))
            ->assertSee(route('docs.index'));
    }
}
