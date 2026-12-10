<?php

namespace Tests\Feature;

use App\Models\GrandSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_calendar_only_returns_availability_details(): void
    {
        $this->bookedSchedule();

        $range = ['start' => '2026-08-01', 'end' => '2026-08-31', 'is_admin' => true];
        $this->getJson(route('grand-schedules.calendar-data', $range))
            ->assertOk()
            ->assertJsonPath('0.title', 'Booked')
            ->assertJsonPath('0.extendedProps.status', 'booked')
            ->assertJsonMissingPath('0.extendedProps.booked_email')
            ->assertJsonMissingPath('0.extendedProps.booked_phone')
            ->assertJsonMissingPath('0.extendedProps.notes');

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson(route('admin.grand-schedules.calendar-data', $range))
            ->assertOk()
            ->assertJsonPath('0.extendedProps.booked_email', 'booking@example.test');
    }

    public function test_invoice_and_payment_proof_require_staff_access(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('proofs/example.png', 'fixture');

        $schedule = $this->bookedSchedule();
        $proof = route('admin.grand-schedules.payment-proof', $schedule);

        $this->get('/grand-schedules/'.$schedule->id.'/invoice')->assertRedirect(route('login'));
        $this->get(route('admin.grand-schedules.invoice', $schedule))->assertRedirect(route('login'));
        $this->get($proof)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get($proof)
            ->assertOk()
            ->assertStreamedContent('fixture');
    }

    private function bookedSchedule(): GrandSchedule
    {
        return GrandSchedule::create([
            'date' => '2026-08-12',
            'day_type' => 'weekday_weekend',
            'price' => 1000000,
            'status' => 'booked',
            'booked_email' => 'booking@example.test',
            'booked_phone' => '081234567890',
            'notes' => 'Catatan internal',
            'transfer_proof' => 'proofs/example.png',
        ]);
    }
}
