<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_messages()
    {
        $this->get(route('admin.messages.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_messages()
    {
        $utilisateur = User::factory()->create(['role' => 'eleve']);

        $this->actingAs($utilisateur)
            ->get(route('admin.messages.index'))
            ->assertForbidden();
    }

    public function test_admin_can_see_messages_list()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $message = $this->creerMessage();

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee($message->nom_complet)
            ->assertSee($message->sujet)
            ->assertSee($message->statut);
    }

    public function test_admin_can_view_message_details()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $message = $this->creerMessage();

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $message->id))
            ->assertOk()
            ->assertSee($message->nom_complet)
            ->assertSee($message->email)
            ->assertSee($message->sujet)
            ->assertSee($message->message);
    }

    public function test_reading_a_message_decreases_unread_count_without_deleting_it()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $messages = collect(range(1, 4))->map(function () {
            return $this->creerMessage();
        });

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $messages->first()->id))
            ->assertOk();

        $this->assertDatabaseCount('contact_messages', 4);
        $this->assertNotNull($messages->first()->fresh()->read_at);

        $this->actingAs($admin)
            ->getJson(route('admin.messages.index'))
            ->assertOk()
            ->assertJson(['count' => 3]);
    }

    public function test_admin_can_update_message_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $message = $this->creerMessage();

        foreach ([ContactMessage::STATUT_EN_COURS, ContactMessage::STATUT_TRAITE, ContactMessage::STATUT_NOUVEAU] as $statut) {
            $this->actingAs($admin)
                ->patch(route('admin.messages.statut.update', $message->id), ['statut' => $statut])
                ->assertRedirect(route('admin.messages.show', $message->id))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('contact_messages', [
                'id' => $message->id,
                'statut' => $statut,
            ]);
        }
    }

    public function test_admin_cannot_set_invalid_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $message = $this->creerMessage();

        $this->actingAs($admin)
            ->patch(route('admin.messages.statut.update', $message->id), ['statut' => 'Inconnu'])
            ->assertSessionHasErrors('statut');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'statut' => ContactMessage::STATUT_NOUVEAU,
        ]);
    }

    public function test_admin_message_content_is_escaped()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $message = $this->creerMessage([
            'sujet' => '<script>alert("sujet")</script>',
            'message' => '<script>alert("message")</script>',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.messages.show', $message->id));

        $response->assertOk();
        $response->assertDontSee('<script>alert("message")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;message&quot;)&lt;/script&gt;', false);
    }

    private function creerMessage(array $attributs = [])
    {
        return ContactMessage::create(array_merge([
            'nom_complet' => 'Amina Test',
            'email' => 'amina@example.com',
            'sujet' => 'Demande d’information',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
            'statut' => ContactMessage::STATUT_NOUVEAU,
        ], $attributs));
    }
}
