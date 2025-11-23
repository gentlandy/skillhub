<?php

namespace Tests\Unit\Models;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_registration(): void
    {
        $registration = Registration::factory()->create();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
        ]);
    }

    public function test_registration_belongs_to_participant(): void
    {
        $participant = Participant::factory()->create();
        $registration = Registration::factory()->create([
            'participant_id' => $participant->id,
        ]);

        $this->assertEquals($participant->id, $registration->participant->id);
    }

    public function test_registration_belongs_to_class(): void
    {
        $class = Classes::factory()->create();
        $registration = Registration::factory()->create([
            'class_id' => $class->id,
        ]);

        $this->assertEquals($class->id, $registration->class->id);
    }

    public function test_registration_date_is_cast_to_date(): void
    {
        $registration = Registration::factory()->create([
            'registration_date' => '2024-01-15',
        ]);

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $registration->registration_date);
    }

    public function test_get_registration_info_returns_array(): void
    {
        $participant = Participant::factory()->create(['name' => 'John']);
        $class = Classes::factory()->create(['name' => 'Math']);
        $registration = Registration::factory()->create([
            'participant_id' => $participant->id,
            'class_id' => $class->id,
            'registration_date' => '2024-01-15',
        ]);

        $info = $registration->getRegistrationInfo();

        $this->assertIsArray($info);
        $this->assertEquals($registration->id, $info['id']);
        $this->assertIsArray($info['participant']);
        $this->assertIsArray($info['class']);
        $this->assertEquals('2024-01-15', $info['registration_date']);
    }
}
