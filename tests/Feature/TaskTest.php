<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $code): User
    {
        $user = User::factory()->create();
        $user->household_id = Household::create(['name' => 'H', 'invite_code' => $code])->id;
        $user->save();

        return $user;
    }

    public function test_add_task_and_keep_it_private(): void
    {
        $owner = $this->member('AAAA');
        $stranger = $this->member('BBBB');

        $this->actingAs($owner)->post('/tasks', [
            'name' => 'Change filter', 'category' => 'home', 'interval_value' => 1,
            'interval_type' => 'months', 'last_done_date' => '2026-01-31',
        ])->assertRedirect('/dashboard');

        $task = Task::firstOrFail();
        $this->assertSame('2026-02-28', $task->next_due_date);
        $this->actingAs($owner)->get('/dashboard')->assertSee('Change filter');
        $this->actingAs($stranger)->get('/dashboard')->assertDontSee('Change filter');
        $this->actingAs($stranger)->delete("/tasks/{$task->id}")->assertNotFound();

        $this->actingAs($owner)->delete("/tasks/{$task->id}");
        $this->assertSoftDeleted($task);
    }
}
