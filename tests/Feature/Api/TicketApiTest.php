<?php

namespace Tests\Feature\Api;

use App\Models\Booking;
use App\Models\JalurPendakian;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_own_tickets(): void
    {
        $user = User::factory()->create();
        $ticket = $this->existingTicketFor($user);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/tickets')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.id', $ticket->id);
    }

    public function test_user_cannot_view_another_users_ticket(): void
    {
        $ticket = $this->existingTicketFor(User::factory()->create());
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/tickets/'.$ticket->id)
            ->assertForbidden();
    }

    public function test_guest_is_rejected(): void
    {
        $this->getJson('/api/tickets')->assertUnauthorized();
    }

    public function test_ticket_response_contains_the_android_fields(): void
    {
        $user = User::factory()->create();
        $ticket = $this->existingTicketFor($user);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/tickets/'.$ticket->id)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'ticket_number',
                    'booking_code',
                    'jalur_pendakian',
                    'tanggal_naik',
                    'status_tiket',
                    'status_checkin',
                    'status_checkout',
                    'qr_code',
                ],
            ]);
    }

    private function existingTicketFor(User $user): Tiket
    {
        $booking = Booking::factory()->for(JalurPendakian::factory(), 'jalur')->create([
            'user_id' => $user->id,
        ]);

        return Tiket::query()->create([
            'booking_id' => $booking->id,
            'nomor_tiket' => 'ARG-TKT-'.fake()->unique()->numerify('######'),
            'qr_code' => 'tickets/test/qr.svg',
            'status_checkin' => false,
            'status_checkout' => false,
        ]);
    }
}
