<?php

namespace Tests\Unit\Models;

use App\Models\Classes;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassesTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_class(): void
    {
        $class = Classes::factory()->create();

        $this->assertDatabaseHas('classes', [
            'id' => $class->id,
            'name' => $class->name,
        ]);
    }

    public function test_class_has_registrations_relationship(): void
    {
        $class = Classes::factory()->create();
        $participant = Participant::factory()->create();

        Registration::factory()->create([
            'class_id' => $class->id,
            'participant_id' => $participant->id,
        ]);

        $this->assertCount(1, $class->registrations);
    }

    public function test_class_has_participants_relationship(): void
    {
        $class = Classes::factory()->create();
        $participant = Participant::factory()->create();

        Registration::factory()->create([
            'class_id' => $class->id,
            'participant_id' => $participant->id,
        ]);

        $this->assertCount(1, $class->participants);
    }

    public function test_has_registrations_returns_true_when_has_registrations(): void
    {
        $class = Classes::factory()->create();
        Registration::factory()->create(['class_id' => $class->id]);

        $this->assertTrue($class->hasRegistrations());
    }

    public function test_has_registrations_returns_false_when_no_registrations(): void
    {
        $class = Classes::factory()->create();

        $this->assertFalse($class->hasRegistrations());
    }

    public function test_get_total_participants_returns_count(): void
    {
        $class = Classes::factory()->create();

        Registration::factory()->count(3)->create(['class_id' => $class->id]);

        $this->assertEquals(3, $class->getTotalParticipants());
    }

    public function test_get_participants_returns_collection(): void
    {
        $class = Classes::factory()->create();
        $participant = Participant::factory()->create();

        Registration::factory()->create([
            'class_id' => $class->id,
            'participant_id' => $participant->id,
        ]);

        $participants = $class->getParticipants();

        $this->assertCount(1, $participants);
        $this->assertEquals($participant->id, $participants->first()->id);
    }

    public function test_get_class_info_returns_array(): void
    {
        $class = Classes::factory()->create([
            'name' => 'Test Class',
            'description' => 'Test Description',
            'instructor' => 'John Doe',
        ]);

        $info = $class->getClassInfo();

        $this->assertIsArray($info);
        $this->assertEquals($class->id, $info['id']);
        $this->assertEquals('Test Class', $info['name']);
        $this->assertEquals('Test Description', $info['description']);
        $this->assertEquals('John Doe', $info['instructor']);
        $this->assertEquals(0, $info['total_participants']);
    }

    public function test_get_truncated_description_returns_full_when_short(): void
    {
        $class = Classes::factory()->create([
            'description' => 'Short description',
        ]);

        $this->assertEquals('Short description', $class->getTruncatedDescription());
    }

    public function test_get_truncated_description_truncates_long_text(): void
    {
        $longDescription = str_repeat('a', 150);
        $class = Classes::factory()->create([
            'description' => $longDescription,
        ]);

        $truncated = $class->getTruncatedDescription(100);

        $this->assertEquals(103, strlen($truncated)); // 100 + '...'
        $this->assertStringEndsWith('...', $truncated);
    }
}
