<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HouseholdTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_user_creates_and_another_joins(): void
    {
        [$first, $second] = User::factory()->count(2)->create();

        $this->actingAs($first)->post('/household', ['name' => 'Home'])->assertRedirect('/household');
        $code = \App\Models\Household::firstOrFail()->invite_code;

        $this->actingAs($second)->post('/household/join', ['invite_code' => strtolower($code)])
            ->assertRedirect('/household');

        $this->assertSame($first->fresh()->household_id, $second->fresh()->household_id);
    }

    public function test_wrong_code_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/household/join', ['invite_code' => 'NOPE'])
            ->assertSessionHasErrors('invite_code');
    }
}
