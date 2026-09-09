<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('legal', [
            'operator' => 'Aftermath GmbH',
            'representative' => 'Max Mustermann',
            'street' => 'Musterstraße 1',
            'postal_code' => '10115',
            'city' => 'Berlin',
            'country' => 'Deutschland',
            'email' => 'privacy@example.test',
            'phone' => '+49 30 1234567',
            'register_court' => 'Amtsgericht Berlin',
            'register_number' => 'HRB 123456',
            'vat_id' => 'DE123456789',
        ]);
    }

    public function test_imprint_is_available_on_a_central_domain(): void
    {
        $response = $this
            ->withoutVite()
            ->get('http://localhost/impressum');

        $response
            ->assertOk()
            ->assertSee('Impressum')
            ->assertSee('Angaben gemäß § 5 DDG')
            ->assertSee('Aftermath GmbH')
            ->assertSee('privacy@example.test')
            ->assertSee(route('privacy'), false);
    }

    public function test_privacy_policy_is_available_on_a_central_domain(): void
    {
        $response = $this
            ->withoutVite()
            ->get('http://localhost/datenschutz');

        $response
            ->assertOk()
            ->assertSee('Datenschutzerklärung')
            ->assertSee('Verantwortlicher')
            ->assertSee('Server-Logfiles')
            ->assertSee('Ihre Rechte')
            ->assertSee(route('imprint'), false);
    }
}
