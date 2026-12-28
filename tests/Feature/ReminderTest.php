<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    private function dueTask(): void
    {
        $user = User::factory()->create();
        $user->household_id = Household::create(['name' => 'H', 'invite_code' => 'EEEE'])->id;
        $user->save();
        Task::create([
            'household_id' => $user->household_id, 'name' => 'Filter', 'category' => 'home',
            'interval_value' => 1, 'interval_type' => 'months',
            'last_done_date' => now()->subMonth()->toDateString(), 'next_due_date' => now()->toDateString(),
        ]);
    }

    public function test_reminder_is_sent_only_once(): void
    {
        $this->dueTask();
        $this->artisan('reminders:send')->expectsOutput('Sent: 1, failed: 0')->assertSuccessful();
        $this->artisan('reminders:send')->expectsOutput('Sent: 0, failed: 0');
        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_failed_delivery_is_recorded(): void
    {
        $this->dueTask();
        Mail::shouldReceive('raw')->andThrow(new RuntimeException('down'));
        $this->artisan('reminders:send')->expectsOutput('Sent: 0, failed: 1');
        $this->assertDatabaseHas('notifications', ['status' => 'failed']);
    }
}
