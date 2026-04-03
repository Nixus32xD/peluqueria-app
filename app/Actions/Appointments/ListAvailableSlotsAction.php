<?php

namespace App\Actions\Appointments;

use App\Models\BarberProfile;
use App\Models\Service;
use App\Services\Availability\AvailabilityService;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ListAvailableSlotsAction
{
    public function __construct(
        protected AvailabilityService $availabilityService,
    ) {
    }

    /**
     * @param Collection<int, Service> $services
     * @return list<array{starts_at:string,label:string,available_barbers:int}>
     */
    public function execute(
        CarbonInterface $date,
        Collection $services,
        ?BarberProfile $barber = null,
    ): array {
        return $this->availabilityService->listAvailableSlots($date, $services, $barber);
    }
}
