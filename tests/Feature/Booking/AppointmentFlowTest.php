<?php

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\BarberProfile;
use App\Models\BusinessSetting;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;

beforeEach(function (): void {
    $this->travelTo(CarbonImmutable::parse('2026-04-06 09:00:00'));
});

function bookingSlot(): string
{
    return CarbonImmutable::parse('2026-04-09 10:00:00')->toDateTimeString();
}

it('confirms an appointment immediately when the customer selects a barber', function () {
    $customer = User::factory()->create();
    $service = Service::query()->firstOrFail();
    $barber = BarberProfile::query()->firstOrFail();

    $response = $this
        ->actingAs($customer)
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
            'requested_barber_id' => $barber->id,
        ]);

    $response->assertRedirect(route('customer.appointments.index'));

    $appointment = Appointment::query()->latest('id')->first();

    expect($appointment->status)->toBe(AppointmentStatus::Confirmed)
        ->and($appointment->barber_id)->toBe($barber->id)
        ->and($appointment->customer_id)->toBe($customer->id);
});

it('creates a pending appointment when the customer does not choose a barber', function () {
    $customer = User::factory()->create();
    $service = Service::query()->firstOrFail();

    $response = $this
        ->actingAs($customer)
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
        ]);

    $response->assertRedirect(route('customer.appointments.index'));

    $appointment = Appointment::query()->latest('id')->first();

    expect($appointment->status)->toBe(AppointmentStatus::Pending)
        ->and($appointment->barber_id)->toBeNull()
        ->and($appointment->requested_barber_id)->toBeNull();
});

it('redirects admins away from the booking flow', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
    ]);

    $this
        ->actingAs($admin)
        ->get(route('booking.index'))
        ->assertRedirect(route('admin.appointments.index'));
});

it('redirects barbers away from the booking flow', function () {
    $barber = BarberProfile::query()->firstOrFail();

    $this
        ->actingAs($barber->user)
        ->get(route('booking.index'))
        ->assertRedirect(route('barber.dashboard'));
});

it('allows admins to update business day exceptions', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
    ]);

    $this
        ->actingAs($admin)
        ->put(route('admin.day-exceptions.update'), [
            'exceptions' => [
                [
                    'exception_date' => '2026-04-09',
                    'is_closed' => true,
                    'opens_at' => null,
                    'closes_at' => null,
                    'reason' => 'Feriado',
                ],
            ],
        ])
        ->assertRedirect();

    $exception = BusinessSetting::current()->dayExceptions()->first();

    expect($exception)->not->toBeNull()
        ->and($exception->is_closed)->toBeTrue()
        ->and($exception->reason)->toBe('Feriado');
});

it('blocks booking when the local is closed by a day exception', function () {
    $customer = User::factory()->create();
    $service = Service::query()->firstOrFail();

    BusinessSetting::current()->dayExceptions()->create([
        'exception_date' => '2026-04-09',
        'is_closed' => true,
        'reason' => 'Feriado',
    ]);

    $this
        ->actingAs($customer)
        ->from(route('booking.index'))
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
        ])
        ->assertRedirect(route('booking.index'))
        ->assertSessionHasErrors('starts_at');
});

it('requires at least one hour of notice to book', function () {
    $customer = User::factory()->create();
    $service = Service::query()->firstOrFail();

    $this
        ->actingAs($customer)
        ->from(route('booking.index'))
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => CarbonImmutable::parse('2026-04-06 09:30:00')->toDateTimeString(),
        ])
        ->assertRedirect(route('booking.index'))
        ->assertSessionHasErrors('starts_at');
});

it('rejects a second appointment for the same barber and slot', function () {
    $service = Service::query()->firstOrFail();
    $barber = BarberProfile::query()->firstOrFail();

    Appointment::query()->create([
        'customer_id' => User::factory()->create()->id,
        'requested_barber_id' => $barber->id,
        'barber_id' => $barber->id,
        'status' => AppointmentStatus::Confirmed,
        'starts_at' => bookingSlot(),
        'ends_at' => CarbonImmutable::parse(bookingSlot())->addMinutes($service->duration_minutes),
        'total_duration_minutes' => $service->duration_minutes,
        'total_price' => $service->price,
        'customer_name_snapshot' => 'Cliente Uno',
        'customer_email_snapshot' => 'cliente1@example.com',
    ]);

    $customer = User::factory()->create();

    $response = $this
        ->actingAs($customer)
        ->from(route('booking.index'))
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
            'requested_barber_id' => $barber->id,
        ]);

    $response
        ->assertRedirect(route('booking.index'))
        ->assertSessionHasErrors('starts_at');

    expect(Appointment::query()->count())->toBe(1);
});

it('allows a barber to take a pending appointment', function () {
    $customer = User::factory()->create();
    $service = Service::query()->firstOrFail();
    $barber = BarberProfile::query()->firstOrFail();

    $appointment = Appointment::query()->create([
        'customer_id' => $customer->id,
        'status' => AppointmentStatus::Pending,
        'starts_at' => bookingSlot(),
        'ends_at' => CarbonImmutable::parse(bookingSlot())->addMinutes($service->duration_minutes),
        'total_duration_minutes' => $service->duration_minutes,
        'total_price' => $service->price,
        'customer_name_snapshot' => $customer->name,
        'customer_email_snapshot' => $customer->email,
    ]);

    $appointment->services()->create([
        'service_id' => $service->id,
        'service_name_snapshot' => $service->name,
        'duration_minutes' => $service->duration_minutes,
        'buffer_minutes' => $service->buffer_minutes,
        'price' => $service->price,
    ]);

    $response = $this
        ->actingAs($barber->user)
        ->post(route('appointments.assign', $appointment));

    $response->assertRedirect();

    $appointment->refresh();

    expect($appointment->status)->toBe(AppointmentStatus::Confirmed)
        ->and($appointment->barber_id)->toBe($barber->id);
});

it('rejects assigning a pending appointment to a barber with a conflicting slot', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
    ]);
    $service = Service::query()->firstOrFail();
    $barber = BarberProfile::query()->firstOrFail();

    Appointment::query()->create([
        'customer_id' => User::factory()->create()->id,
        'requested_barber_id' => $barber->id,
        'barber_id' => $barber->id,
        'status' => AppointmentStatus::Confirmed,
        'starts_at' => bookingSlot(),
        'ends_at' => CarbonImmutable::parse(bookingSlot())->addMinutes($service->duration_minutes),
        'total_duration_minutes' => $service->duration_minutes,
        'total_price' => $service->price,
        'customer_name_snapshot' => 'Cliente ocupado',
        'customer_email_snapshot' => 'ocupado@example.com',
    ]);

    $pendingAppointment = Appointment::query()->create([
        'customer_id' => User::factory()->create()->id,
        'status' => AppointmentStatus::Pending,
        'starts_at' => bookingSlot(),
        'ends_at' => CarbonImmutable::parse(bookingSlot())->addMinutes($service->duration_minutes),
        'total_duration_minutes' => $service->duration_minutes,
        'total_price' => $service->price,
        'customer_name_snapshot' => 'Cliente pendiente',
        'customer_email_snapshot' => 'pendiente@example.com',
    ]);

    $pendingAppointment->services()->create([
        'service_id' => $service->id,
        'service_name_snapshot' => $service->name,
        'duration_minutes' => $service->duration_minutes,
        'buffer_minutes' => $service->buffer_minutes,
        'price' => $service->price,
    ]);

    $this
        ->actingAs($admin)
        ->from(route('admin.appointments.index'))
        ->post(route('appointments.assign', $pendingAppointment), [
            'barber_id' => $barber->id,
        ])
        ->assertRedirect(route('admin.appointments.index'))
        ->assertSessionHasErrors('starts_at');
});

it('blocks a second pending appointment when only one barber can perform the service', function () {
    $service = Service::query()->firstOrFail();
    $barbers = BarberProfile::query()->get();
    $primaryBarber = $barbers->firstOrFail();

    $primaryBarber->services()->sync([$service->id]);

    $barbers->slice(1)->each(fn (BarberProfile $barber) => $barber->services()->detach($service->id));

    $firstCustomer = User::factory()->create();
    $secondCustomer = User::factory()->create();

    $this
        ->actingAs($firstCustomer)
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
        ])
        ->assertRedirect(route('customer.appointments.index'));

    $response = $this
        ->actingAs($secondCustomer)
        ->from(route('booking.index'))
        ->post(route('appointments.store'), [
            'services' => [$service->id],
            'starts_at' => bookingSlot(),
        ]);

    $response
        ->assertRedirect(route('booking.index'))
        ->assertSessionHasErrors('starts_at');

    expect(Appointment::query()->count())->toBe(1);
});
