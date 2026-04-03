<?php

namespace App\Policies;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\BusinessSetting;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin()
            || $appointment->customer_id === $user->id
            || $appointment->barber?->user_id === $user->id
            || $appointment->requestedBarber?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($appointment->status->isTerminal()) {
            return false;
        }

        if ($appointment->barber?->user_id === $user->id || $appointment->requestedBarber?->user_id === $user->id) {
            return true;
        }

        if ($appointment->customer_id !== $user->id) {
            return false;
        }

        $settings = BusinessSetting::query()->first();

        if ($settings === null) {
            return true;
        }

        return $appointment->starts_at->greaterThan(now()->addMinutes($settings->cancellation_notice_minutes));
    }

    public function assign(User $user, Appointment $appointment): bool
    {
        if ($appointment->status !== AppointmentStatus::Pending) {
            return false;
        }

        return $user->isAdmin() || $user->isBarber();
    }

    public function complete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin() || $appointment->barber?->user_id === $user->id;
    }
}
