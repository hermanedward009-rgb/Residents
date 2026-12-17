<?php

namespace Tests\Feature;

use App\Models\ElectricityPayment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectricityReceiptAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_resident_can_view_another_residents_receipt(): void
    {
        $room = Room::query()->create(['number' => 101, 'label' => 'Room 101']);
        $owner = User::factory()->create([
            'role' => 'resident',
            'approval_status' => 'approved',
            'room_id' => $room->id,
        ]);
        $viewer = User::factory()->create([
            'role' => 'resident',
            'approval_status' => 'approved',
            'room_id' => $room->id,
        ]);

        $payment = ElectricityPayment::query()->create([
            'user_id' => $owner->id,
            'room_id' => $room->id,
            'amount' => 50000,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'mobile',
            'status' => 'verified',
            'receipt_data' => base64_encode('fake-image-bytes'),
            'receipt_mime_type' => 'image/png',
        ]);

        $response = $this->actingAs($viewer)->get(route('electricity.receipt', $payment));

        $response->assertOk();
        $response->assertHeader('content-type', 'image/png');
    }

    public function test_pending_resident_is_redirected_before_viewing_receipt(): void
    {
        $room = Room::query()->create(['number' => 102, 'label' => 'Room 102']);
        $owner = User::factory()->create([
            'role' => 'resident',
            'approval_status' => 'approved',
            'room_id' => $room->id,
        ]);
        $viewer = User::factory()->create([
            'role' => 'resident',
            'approval_status' => 'pending',
            'room_id' => $room->id,
        ]);

        $payment = ElectricityPayment::query()->create([
            'user_id' => $owner->id,
            'room_id' => $room->id,
            'amount' => 50000,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'mobile',
            'status' => 'verified',
            'receipt_data' => base64_encode('fake-image-bytes'),
            'receipt_mime_type' => 'image/png',
        ]);

        $this->actingAs($viewer)->get(route('electricity.receipt', $payment))->assertRedirect(route('pending-approval'));
    }
}
