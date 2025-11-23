<?php

namespace Tests\Feature;

use App\Models\Classes;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_classes(): void
    {
        Classes::factory()->count(3)->create();

        $response = $this->get(route('classes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('classes.index');
        $response->assertViewHas('classes');
    }

    public function test_create_displays_form(): void
    {
        $response = $this->get(route('classes.create'));

        $response->assertStatus(200);
        $response->assertViewIs('classes.create');
    }

    public function test_store_creates_class(): void
    {
        $data = [
            'name' => 'Math 101',
            'description' => 'Basic mathematics',
            'instructor' => 'Prof. Smith',
        ];

        $response = $this->post(route('classes.store'), $data);

        $response->assertRedirect(route('classes.index'));
        $this->assertDatabaseHas('classes', ['name' => 'Math 101']);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('classes.store'), []);

        $response->assertSessionHasErrors(['name', 'description', 'instructor']);
    }

    public function test_show_displays_class(): void
    {
        $class = Classes::factory()->create();

        $response = $this->get(route('classes.show', $class));

        $response->assertStatus(200);
        $response->assertViewIs('classes.show');
        $response->assertViewHas('class');
    }

    public function test_edit_displays_form(): void
    {
        $class = Classes::factory()->create();

        $response = $this->get(route('classes.edit', $class));

        $response->assertStatus(200);
        $response->assertViewIs('classes.edit');
    }

    public function test_update_modifies_class(): void
    {
        $class = Classes::factory()->create();

        $response = $this->put(route('classes.update', $class), [
            'name' => 'Updated Class',
            'description' => 'Updated description',
            'instructor' => 'New Instructor',
        ]);

        $response->assertRedirect(route('classes.index'));
        $this->assertDatabaseHas('classes', [
            'id' => $class->id,
            'name' => 'Updated Class',
        ]);
    }

    public function test_destroy_deletes_class_without_registrations(): void
    {
        $class = Classes::factory()->create();

        $response = $this->delete(route('classes.destroy', $class));

        $response->assertRedirect(route('classes.index'));
        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_destroy_prevents_deletion_with_registrations(): void
    {
        $class = Classes::factory()->create();
        Registration::factory()->create(['class_id' => $class->id]);

        $response = $this->delete(route('classes.destroy', $class));

        $response->assertRedirect(route('classes.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('classes', ['id' => $class->id]);
    }
}
