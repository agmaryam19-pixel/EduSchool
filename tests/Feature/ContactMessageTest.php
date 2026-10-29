<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_contact_form()
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="contact"', false);
        $response->assertSee('name="nom_complet"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="sujet"', false);
        $response->assertSee('name="message"', false);
    }

    public function test_contact_message_can_be_stored()
    {
        Mail::fake();
        Notification::fake();

        $response = $this->post('/contact', [
            'nom_complet' => 'Amina Test',
            'email' => 'AMINA@EXAMPLE.COM',
            'sujet' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
        ]);

        $response->assertRedirect(url('/#contact'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'nom_complet' => 'Amina Test',
            'email' => 'amina@example.com',
            'sujet' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
            'statut' => ContactMessage::STATUT_NOUVEAU,
        ]);

        Mail::assertNothingSent();
        Notification::assertNothingSent();
    }

    public function test_contact_message_requires_valid_data()
    {
        $response = $this->post('/contact', []);

        $response->assertRedirect(url('/#contact'));
        $response->assertSessionHasErrors(['nom_complet', 'email', 'sujet', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_message_rejects_invalid_email()
    {
        $response = $this->post('/contact', [
            'nom_complet' => 'Amina Test',
            'email' => 'adresse-invalide',
            'sujet' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_prevents_message_storage()
    {
        $response = $this->post('/contact', [
            'nom_complet' => 'Robot Test',
            'email' => 'robot@example.com',
            'sujet' => 'Message automatisé',
            'message' => 'Ce message ne doit pas être enregistré.',
            'site_web' => 'https://spam.example',
        ]);

        $response->assertRedirect(url('/#contact'));
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_submissions_are_rate_limited()
    {
        $donnees = [
            'nom_complet' => 'Amina Test',
            'email' => 'amina@example.com',
            'sujet' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
        ];

        $this->post('/contact', $donnees)->assertRedirect(url('/#contact'));
        $this->post('/contact', $donnees)->assertRedirect(url('/#contact'));
        $this->post('/contact', $donnees)->assertRedirect(url('/#contact'));

        $this->post('/contact', $donnees)->assertStatus(429);
    }
}
