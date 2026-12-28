<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\Task;
use App\Models\User;
use App\Services\PushSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PushTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_is_saved_once(): void
    {
        $user = User::factory()->create();
        $sub = ['endpoint' => 'https://push.example.com/abc', 'keys' => ['p256dh' => 'k', 'auth' => 'a']];

        $this->actingAs($user)->postJson('/push/subscribe', $sub)->assertNoContent();
        $this->actingAs($user)->postJson('/push/subscribe', $sub)->assertNoContent();
        $this->assertDatabaseCount('push_subscriptions', 1);
    }

    public function test_browser_preference_uses_push(): void
    {
        $user = User::factory()->create();
        $user->household_id = Household::create(['name' => 'H', 'invite_code' => 'FFFF'])->id;
        $user->save();
        DB::table('reminder_preferences')->insert(['user_id' => $user->id, 'method' => 'browser', 'lead_days' => 7]);
        Task::create([
            'household_id' => $user->household_id, 'name' => 'Filter', 'category' => 'home',
            'interval_value' => 1, 'interval_type' => 'months',
            'last_done_date' => now()->subMonth()->toDateString(), 'next_due_date' => now()->toDateString(),
        ]);
        $this->mock(PushSender::class)->shouldReceive('send')->once()->andReturn(true);

        $this->artisan('reminders:send')->expectsOutput('Sent: 1, failed: 0');
    }
}
