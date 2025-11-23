<?php

namespace Tests\Unit\Models;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipantTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_participant(): void
    {
        $participant = Participant::factory()->create();

        $this->assertDatabaseHas('participants', [
            'id' => $participant->id,
            'email' => $participant->email,
        ]);
    }

    public function test_participant_has_registrations_relationship(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();

        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $this->assertCount(1, $participant->registrations);
    }

    public function test_participant_has_classes_relationship(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();

        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $this->assertCount(1, $participant->classes);
    }

    public function test_has_registrations_returns_true_when_has_registrations(): void
    {
        $participant = Participant::factory()->create();
        Registration::factory()->create(['participant_id' => $participant->id]);

        $this->assertTrue($participant->hasRegistrations());
    }

    public function test_has_registrations_returns_false_when_no_registrations(): void
    {
        $participant = Participant::factory()->create();

        $this->assertFalse($participant->hasRegistrations());
    }

    public function test_get_classes_returns_collection(): void
    {
        $participant = Participant::factory()->create();
        $class = Classes::factory()->create();

        Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
        ]);

        $classes = $participant->getClasses();

        $this->assertCount(1, $classes);
        $this->assertEquals($class->id, $classes->first()->id);
    }

    public function test_get_full_info_returns_array(): void
    {
        $participant = Participant::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'address' => '123 Main St',
        ]);

        $info = $participant->getFullInfo();

        $this->assertIsArray($info);
        $this->assertEquals($participant->id, $info['id']);
        $this->assertEquals('John Doe', $info['name']);
        $this->assertEquals('john@example.com', $info['email']);
        $this->assertEquals('1234567890', $info['phone']);
        $this->assertEquals('123 Main St', $info['address']);
    }

    public function test_get_formatted_phone_returns_phone(): void
    {
        $participant = Participant::factory()->create([
            'phone' => '1234567890',
        ]);

        $this->assertEquals('1234567890', $participant->getFormattedPhone());
    }

    public function test_get_display_name_with_email_returns_formatted_string(): void
    {
        $participant = Participant::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->assertEquals('John Doe (john@example.com)', $participant->getDisplayNameWithEmail());
    }
}
