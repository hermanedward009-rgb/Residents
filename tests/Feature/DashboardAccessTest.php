<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_resident_can_load_dashboard_after_login(): void
    {
        $user = User::factory()->create([
            'role' => 'resident',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Hello', false);
        $response->assertSee('portal-sidebar--premium', false);
        $response->assertSee('Block L – Better Together', false);
    }
}