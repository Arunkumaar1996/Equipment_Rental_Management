<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\EquipmentLocationHistory;
use Carbon\Carbon;

class LocationTrackingService
{
    /**
     * Ingest GPS coordinate update from device or mobile app.
     */
    public function recordLocation(
        Equipment $equipment,
        float $latitude,
        float $longitude,
        ?float $speed = null,
        ?float $altitude = null,
        ?float $accuracy = null,
        ?int $batteryLevel = null,
        ?string $address = null,
        string $source = 'gps_device',
        ?int $bookingId = null,
        ?int $customerId = null
    ): EquipmentLocationHistory {
        // Record telemetry history
        $history = EquipmentLocationHistory::create([
            'equipment_id' => $equipment->id,
            'booking_id' => $bookingId,
            'customer_id' => $customerId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'altitude' => $altitude,
            'speed' => $speed,
            'accuracy' => $accuracy,
            'battery_level' => $batteryLevel,
            'address' => $address,
            'source' => $source,
            'recorded_at' => Carbon::now(),
        ]);

        // Update equipment's current coordinates
        $equipment->update([
            'latitude' => $latitude,
            'longitude' => $longitude,
            'current_location_name' => $address ?? $equipment->current_location_name,
        ]);

        return $history;
    }

    /**
     * Get route history for mapping and playback.
     */
    public function getRouteHistory(int $equipmentId, ?int $limit = 100): array
    {
        return EquipmentLocationHistory::where('equipment_id', $equipmentId)
            ->latest('recorded_at')
            ->take($limit)
            ->get()
            ->reverse()
            ->values()
            ->toArray();
    }
}
