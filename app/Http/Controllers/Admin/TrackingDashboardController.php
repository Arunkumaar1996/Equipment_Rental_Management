<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentLocationHistory;
use App\Services\LocationTrackingService;
use Illuminate\Http\Request;

class TrackingDashboardController extends Controller
{
    protected LocationTrackingService $trackingService;

    public function __construct(LocationTrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    public function index(Request $request)
    {
        $equipmentList = Equipment::with(['category', 'primaryImage', 'rentals' => function ($q) {
            $q->where('status', 'active')->with('customer');
        }])->whereNotNull('latitude')->whereNotNull('longitude')->get();

        $selectedEquipment = null;
        $breadcrumbs = [];

        if ($request->filled('equipment_id')) {
            $selectedEquipment = Equipment::with(['category', 'primaryImage'])->find($request->get('equipment_id'));
            if ($selectedEquipment) {
                $breadcrumbs = $this->trackingService->getRouteHistory($selectedEquipment->id, 50);
            }
        }

        return view('admin.tracking.index', compact('equipmentList', 'selectedEquipment', 'breadcrumbs'));
    }

    public function getEquipmentCoordinates($id)
    {
        $equipment = Equipment::findOrFail($id);
        $history = $this->trackingService->getRouteHistory($equipment->id, 50);

        return response()->json([
            'success' => true,
            'equipment' => [
                'id' => $equipment->id,
                'name' => $equipment->name,
                'code' => $equipment->equipment_code,
                'status' => $equipment->status,
                'lat' => (float) $equipment->latitude,
                'lng' => (float) $equipment->longitude,
                'location' => $equipment->current_location_name,
            ],
            'breadcrumbs' => $history,
        ]);
    }
}
