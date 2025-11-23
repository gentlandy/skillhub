<?php

namespace Tests\Feature;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_participants(): void
    {
        Participant::factory()->count(3)->create();

        $response = $this->get(route('participants.index'));

        $response->assertStatus(200);
        $response->assertViewIs('participants.index');
        $response->assertViewHas('participants');
    }

    public function test_create_displays_form(): void
    {
        $response = $this->get(route('participants.create'));

        $response->assertStatus(200);
        $response->assertViewIs('participants.create');
    }

    public function test_store_creates_participant(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St',
        ];

        $response = $this->post(route('participants.store'), $data);

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseHas('participants', ['email' => 'john@example.com']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('participants.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_store_validates_unique_email(): void
    {
        Participant::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('participants.store'), [
            'name' => 'New User',
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_show_displays_participant(): void
    {
        $participant = Participant::factory()->create();

        $response = $this->get(route('participants.show', $participant));

        $response->assertStatus(200);
        $response->assertViewIs('participants.show');
        $response->assertViewHas('participant');
    }

    public function test_edit_displays_form(): void
    {
        $participant = Participant::factory()->create();

        $response = $this->get(route('participants.edit', $participant));

        $response->assertStatus(200);
        $response->assertViewIs('participants.edit');
    }

    public function test_update_modifies_participant(): void
    {
        $participant = Participant::factory()->create();

        $response = $this->put(route('participants.update', $participant), [
            'name' => 'Updated Name',
            'email' => $participant->email,
            'phone' => '9876543210',
        ]);

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseHas('participants', [
            'id' => $participant->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_update_allows_same_email(): void
    {
        $participant = Participant::factory()->create(['email' => 'test@example.com']);

        $response = $this->put(route('participants.update', $participant), [
            'name' => 'Updated',
            'email' => 'test@example.com',
            'phone' => '123',
        ]);

        $response->assertRedirect(route('participants.index'));
    }

    public function test_destroy_deletes_participant_without_registrations(): void
    {
        $participant = Participant::factory()->create();

        $response = $this->delete(route('participants.destroy', $participant));

        $response->assertRedirect(route('participants.index'));
        $this->assertDatabaseMissing('participants', ['id' => $participant->id]);
    }

    public function test_destroy_prevents_deletion_with_registrations(): void
    {
        $participant = Participant::factory()->create();
        Registration::factory()->create(['participant_id' => $participant->id]);

        $response = $this->delete(route('participants.destroy', $participant));

        $response->assertRedirect(route('participants.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('participants', ['id' => $participant->id]);
    }
}
