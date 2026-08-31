<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Services\LocationTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingApiController extends Controller
{
    protected LocationTrackingService $trackingService;

    public function __construct(LocationTrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    public function storeLocation(Request $request, $id): JsonResponse
    {
        $equipment = Equipment::findOrFail($id);

        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'speed' => ['nullable', 'numeric', 'min:0'],
            'altitude' => ['nullable', 'numeric'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'battery_level' => ['nullable', 'integer', 'between:0,100'],
            'address' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'in:gps_device,mobile_app,manual_checkin'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
        ]);

        $history = $this->trackingService->recordLocation(
            $equipment,
            (float) $data['latitude'],
            (float) $data['longitude'],
            isset($data['speed']) ? (float) $data['speed'] : null,
            isset($data['altitude']) ? (float) $data['altitude'] : null,
            isset($data['accuracy']) ? (float) $data['accuracy'] : null,
            isset($data['battery_level']) ? (int) $data['battery_level'] : null,
            $data['address'] ?? null,
            $data['source'] ?? 'gps_device',
            $data['booking_id'] ?? null,
            $request->user()?->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Location telemetry recorded successfully',
            'data' => $history,
            'errors' => null,
        ]);
    }

    public function getEquipmentTrack($equipmentId): JsonResponse
    {
        $equipment = Equipment::findOrFail($equipmentId);
        $route = $this->trackingService->getRouteHistory($equipment->id, 100);

        return response()->json([
            'success' => true,
            'message' => 'Route history retrieved',
            'data' => [
                'equipment' => [
                    'id' => $equipment->id,
                    'name' => $equipment->name,
                    'current_latitude' => $equipment->latitude,
                    'current_longitude' => $equipment->longitude,
                    'location_name' => $equipment->current_location_name,
                ],
                'breadcrumbs' => $route,
            ],
            'errors' => null,
        ]);
    }
}
