<?php

namespace Tests\Feature;

use App\Models\Household;
use App\Models\User;
use Database\Seeders\StarterTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TemplateExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_template_prefills_and_csv_downloads(): void
    {
        $this->seed(StarterTemplateSeeder::class);
        $user = User::factory()->create();
        $user->household_id = Household::create(['name' => 'H', 'invite_code' => 'DDDD'])->id;
        $user->save();
        $id = DB::table('starter_templates')->where('name', 'Descale kettle')->value('id');

        $this->actingAs($user)->get("/tasks/create?template=$id")->assertOk()->assertSee('value="Descale kettle"', false);

        $csv = $this->actingAs($user)->get('/export/history')->assertOk()->streamedContent();
        $this->assertStringContainsString('Task,Category,Date', $csv);
    }
}
