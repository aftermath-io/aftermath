<?php

namespace Tests\Feature;

use App\Mail\LegalContactMessage;
use Illuminate\Support\Facades\Mail;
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
            ->assertSee('Nachricht senden')
            ->assertSee(route('legal-contact.store'), false)
            ->assertSee('privacy [at] example [dot] test')
            ->assertDontSee('privacy@example.test')
            ->assertDontSee('mailto:', false)
            ->assertSee(route('privacy'), false);
    }

    public function test_contact_form_sends_to_the_configured_legal_recipient(): void
    {
        Mail::fake();

        $response = $this->post('http://localhost/impressum/kontakt', [
            'name' => 'Erika Mustermann',
            'email' => 'erika@example.test',
            'message' => 'Bitte kontaktieren Sie mich.',
        ]);

        $response->assertRedirect(route('imprint'));

        Mail::assertSent(LegalContactMessage::class, function (LegalContactMessage $mail): bool {
            return $mail->hasTo('privacy@example.test')
                && $mail->name === 'Erika Mustermann'
                && $mail->email === 'erika@example.test'
                && $mail->message === 'Bitte kontaktieren Sie mich.';
        });
    }

    public function test_contact_form_honeypot_does_not_send_an_email(): void
    {
        Mail::fake();

        $response = $this->post('http://localhost/impressum/kontakt', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.test',
            'message' => 'Spam',
            'website' => 'https://example.test',
        ]);

        $response->assertSessionHasErrors('website');
        Mail::assertNotSent(LegalContactMessage::class);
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
            ->assertDontSee('privacy@example.test')
            ->assertDontSee('mailto:', false)
            ->assertSee(route('imprint'), false);
    }
}
