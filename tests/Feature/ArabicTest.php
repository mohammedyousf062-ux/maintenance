<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArabicTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_switch_to_arabic(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/lang/ar')->assertRedirect();
        $this->assertSame('ar', $user->fresh()->locale);
        $this->actingAs($user)->get('/preferences')->assertSee('dir="rtl"', false)->assertSee('ذكّرني عبر');
    }
}
