<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Task;


class TaskFilterTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_filter_today_tasks()
{
    Task::factory()->create([
        'due_date' => now(),
    ]);

    Task::factory()->create([
        'due_date' => now()->addDay(),
    ]);

    $response = $this->getJson('/api/tasks?filter=today');

    $response->assertStatus(200)
             ->assertJsonCount(1, 'data');
}


public function test_filter_upcoming_tasks()
{
    Task::factory()->create([
        'due_date' => now()->addDays(2),
    ]);

    Task::factory()->create([
        'due_date' => now()->subDay(),
    ]);

    $response = $this->getJson('/api/tasks?filter=upcoming');

    $response->assertStatus(200)
             ->assertJsonCount(1, 'data');
}


public function test_filter_completed_tasks()
{
    Task::factory()->create([
        'is_completed' => true,
    ]);

    Task::factory()->create([
        'is_completed' => false,
    ]);

    $response = $this->getJson('/api/tasks?filter=completed');

    $response->assertStatus(200)
             ->assertJsonCount(1, 'data');
}


public function test_filter_inbox_tasks()
{
    Task::factory()->create([
        'is_completed' => false,
    ]);

    Task::factory()->create([
        'is_completed' => true,
    ]);

    $response = $this->getJson('/api/tasks?filter=inbox');

    $response->assertStatus(200)
             ->assertJsonCount(1, 'data');
}


}
