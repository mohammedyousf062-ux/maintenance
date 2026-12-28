<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_done_adds_history_and_old_dates_do_not_move_task_back(): void
    {
        $user = User::factory()->create();
        $user->household_id = Household::create(['name' => 'H', 'invite_code' => 'CCCC'])->id;
        $user->save();
        $task = Task::create([
            'household_id' => $user->household_id, 'name' => 'Filter', 'category' => 'home',
            'interval_value' => 1, 'interval_type' => 'months',
            'last_done_date' => '2026-01-10', 'next_due_date' => '2026-02-10',
        ]);

        $this->actingAs($user)->post("/tasks/{$task->id}/done", ['done_on' => '2026-03-15', 'cost' => 12.5]);
        $this->actingAs($user)->post("/tasks/{$task->id}/done", ['done_on' => '2026-02-01']);

        $this->assertSame('2026-03-15', $task->fresh()->last_done_date);
        $this->assertSame('2026-04-15', $task->fresh()->next_due_date);
        $this->assertDatabaseCount('completion_entries', 2);
        $this->actingAs($user)->get("/tasks/{$task->id}/history")->assertOk()->assertSee('2026-02-01');
    }
}
