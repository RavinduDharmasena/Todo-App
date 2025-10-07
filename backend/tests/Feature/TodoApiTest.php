<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_todo(): void
    {
        $payload = ['title' => 'Write tests', 'description' => 'Test Description'];

        $this->postJson('/api/todo', $payload)
            ->assertCreated()
            ->assertJsonFragment(['title' => 'Write tests', 'description' => 'Test Description']);

        $this->assertDatabaseHas('todos', [
            'title' => 'Write tests',
        ]);
    }

    public function test_it_validates_on_create(): void
    {
        $this->postJson('/api/todo', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_it_updates_a_todo(): void
    {
        $todo = Todo::factory()->create(['is_completed' => false]);

        $this->putJson("/api/todo/{$todo->id}", ['is_completed' => true])
            ->assertOk()
            ->assertJsonFragment(['is_completed' => 1]);

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'is_completed' => 1,
        ]);
    }

    public function test_it_validates_on_update(): void
    {
        $todo = Todo::factory()->create();

        $this->putJson("/api/todo/{$todo->id}", ['is_completed' => '123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['is_completed']);
    }

    // public function test_it_lists_todos(): void
    // {
    //     Todo::factory()->create(['title' => 'Buy milk']);
    //     // Todo::factory()->create(['title' => 'Walk dog']);

    //     $this->getJson('/api/todo')
    //         ->assertOk()
    //         ->assertJsonFragment(['title' => 'Buy milk']);
    //         // ->assertJsonFragment(['title' => 'Walk dog']);
    // }
}
