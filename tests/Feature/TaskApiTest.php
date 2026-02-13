<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tasks(): void
    {
        $this->getJson('/api/tasks')
            ->assertStatus(401);
    }

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/tasks', [
                'title' => 'Test task',
                'description' => 'Created by test',
                'priority' => 2,
                'status' => 'todo',
            ])
            ->assertStatus(201)
            ->assertJsonFragment(['title' => 'Test task']);
    }

    public function test_user_cannot_update_other_users_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $task = Task::create([
            'title' => 'Owner task',
            'description' => 'x',
            'creator_id' => $owner->id,
            'status' => 'todo',
            'priority' => 1,
        ]);

        $this->actingAs($other, 'sanctum')
            ->putJson("/api/tasks/{$task->id}", [
                'title' => 'Hacked title',
            ])
            ->assertStatus(403);
    }

    public function test_owner_can_delete_task(): void
    {
        $owner = User::factory()->create();

        $task = Task::create([
            'title' => 'To delete',
            'description' => 'x',
            'creator_id' => $owner->id,
            'status' => 'todo',
            'priority' => 1,
        ]);

        $this->actingAs($owner, 'sanctum')
            ->deleteJson("/api/tasks/{$task->id}")
            ->assertStatus(204);
    }
}
