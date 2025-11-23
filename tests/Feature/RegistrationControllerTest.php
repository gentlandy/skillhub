<?php

namespace Tests\Feature;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_registrations(): void
    {
        Registration::factory()->count(3)->create();

        $response = $this->get(route('registrations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('registrations.index');
        $response->assertViewHas('registrations');
    }

    public function test_create_displays_form(): void
    {
        $response = $this->get(route('registrations.create'));

        $response->assertStatus(200);
        $response->assertViewIs('registrations.create');
        $response->assertViewHas('participants');
        $response->assertViewHas('classes');
    }

    public function test_store_creates_registration(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();

        $data = [
            'participant_id' => $participant->id,
            'class_id' => $class->id,
            'registration_date' => '2024-01-15',
        ];

        $response = $this->post(route('registrations.store'), $data);

        $response->assertRedirect(route('registrations.index'));
        $this->assertDatabaseHas('registrations', [
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('registrations.store'), []);

        $response->assertSessionHasErrors(['participant_id', 'class_id', 'registration_date']);
    }

    public function test_store_validates_participant_exists(): void
    {
        $class = Classes::factory()->create();

        $response = $this->post(route('registrations.store'), [
            'participant_id' => 9999,
            'class_id' => $class->id,
            'registration_date' => '2024-01-15',
        ]);

        $response->assertSessionHasErrors(['participant_id']);
    }

    public function test_store_validates_class_exists(): void
    {
        $participant = Participant::factory()->create();

        $response = $this->post(route('registrations.store'), [
            'participant_id' => $participant->id,
            'class_id' => 9999,
            'registration_date' => '2024-01-15',
        ]);

        $response->assertSessionHasErrors(['class_id']);
    }

    public function test_store_prevents_duplicate_registration(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();

        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $response = $this->post(route('registrations.store'), [
            'participant_id' => $participant->id,
            'class_id' => $class->id,
            'registration_date' => '2024-01-15',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertCount(1, Registration::where([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ])->get());
    }

    public function test_show_displays_registration(): void
    {
        $registration = Registration::factory()->create();

        $response = $this->get(route('registrations.show', $registration));

        $response->assertStatus(200);
        $response->assertViewIs('registrations.show');
        $response->assertViewHas('registration');
    }

    public function test_destroy_deletes_registration(): void
    {
        $registration = Registration::factory()->create();

        $response = $this->delete(route('registrations.destroy', $registration));

        $response->assertRedirect(route('registrations.index'));
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
    }

    public function test_participant_classes_displays_classes(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();
        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $response = $this->get(route('participants.classes', $participant));

        $response->assertStatus(200);
        $response->assertViewIs('registrations.participant-classes');
        $response->assertViewHas('participant');
    }

    public function test_class_participants_displays_participants(): void
    {
        $class = Classes::factory()->create();
        $participant = Participant::factory()->create();
        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $response = $this->get(route('classes.participants', $class));

        $response->assertStatus(200);
        $response->assertViewIs('registrations.class-participants');
        $response->assertViewHas('class');
    }
}
