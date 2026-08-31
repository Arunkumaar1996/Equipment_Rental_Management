<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Expense;
use App\Models\MaintenanceRecord;
use App\Models\ServiceRecord;
use App\Models\SparePart;
use App\Models\SparePartTransaction;
use App\Services\AuditLogService;
use App\Services\MaintenanceSchedulerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    protected MaintenanceSchedulerService $maintenanceScheduler;

    public function __construct(MaintenanceSchedulerService $maintenanceScheduler)
    {
        $this->maintenanceScheduler = $maintenanceScheduler;
    }

    public function index(Request $request)
    {
        $maintenanceRecords = MaintenanceRecord::with('equipment')
            ->latest('maintenance_date')
            ->paginate(10);

        $serviceRecords = ServiceRecord::with('equipment')
            ->latest('service_date')
            ->take(5)
            ->get();

        $equipmentList = Equipment::all();
        $spareParts = SparePart::all();
        $alerts = $this->maintenanceScheduler->getFleetAlerts();

        return view('admin.maintenance.index', compact('maintenanceRecords', 'serviceRecords', 'equipmentList', 'spareParts', 'alerts'));
    }

    public function storeMaintenance(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'maintenance_type' => ['required', 'in:preventive,breakdown,emergency,general,seasonal'],
            'maintenance_date' => ['required', 'date'],
            'meter_reading' => ['required', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'labour_cost' => ['nullable', 'numeric', 'min:0'],
            'vendor_name' => ['nullable', 'string', 'max:100'],
            'technician_name' => ['nullable', 'string', 'max:100'],
            'spare_part_id' => ['nullable', 'exists:spare_parts,id'],
            'spare_part_quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $equipment = Equipment::findOrFail($data['equipment_id']);

        DB::transaction(function () use ($data, $equipment) {
            $partsCost = 0.0;
            $partsUsed = [];

            if (!empty($data['spare_part_id']) && !empty($data['spare_part_quantity'])) {
                $part = SparePart::findOrFail($data['spare_part_id']);
                $qty = (int) $data['spare_part_quantity'];
                $unitCost = (float) $part->selling_price;
                $tot = $unitCost * $qty;
                $partsCost += $tot;

                $partsUsed[] = [
                    'part_id' => $part->id,
                    'part_name' => $part->part_name,
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'total' => $tot,
                ];

                // Deduct inventory
                $part->decrement('stock_quantity', $qty);
            }

            $labourCost = (float) ($data['labour_cost'] ?? 0);
            $totalCost = $labourCost + $partsCost;

            $record = MaintenanceRecord::create([
                'equipment_id' => $equipment->id,
                'maintenance_type' => $data['maintenance_type'],
                'maintenance_date' => $data['maintenance_date'],
                'meter_reading' => $data['meter_reading'],
                'reason' => $data['reason'] ?? null,
                'description' => $data['description'],
                'parts_used' => $partsUsed,
                'labour_cost' => $labourCost,
                'parts_cost' => $partsCost,
                'total_cost' => $totalCost,
                'vendor_name' => $data['vendor_name'] ?? null,
                'technician_name' => $data['technician_name'] ?? null,
                'status' => 'completed',
            ]);

            // If parts used, log transaction
            if (!empty($data['spare_part_id']) && !empty($data['spare_part_quantity'])) {
                SparePartTransaction::create([
                    'spare_part_id' => $data['spare_part_id'],
                    'equipment_id' => $equipment->id,
                    'maintenance_id' => $record->id,
                    'transaction_type' => 'consumption',
                    'quantity' => -(int) $data['spare_part_quantity'],
                    'unit_cost' => $unitCost,
                    'total_cost' => $partsCost,
                    'notes' => "Consumed during {$data['maintenance_type']} maintenance for {$equipment->name}",
                ]);
            }

            // Record Expense
            if ($totalCost > 0) {
                Expense::create([
                    'expense_number' => 'EXP-' . date('Y') . '-' . str_pad((string) (Expense::count() + 1), 5, '0', STR_PAD_LEFT),
                    'equipment_id' => $equipment->id,
                    'category' => 'maintenance',
                    'amount' => $totalCost,
                    'expense_date' => $data['maintenance_date'],
                    'vendor_name' => $data['vendor_name'] ?? 'In-house Technician',
                    'description' => "Maintenance for {$equipment->name}: {$data['description']}",
                    'created_by' => Auth::id(),
                ]);
            }

            // Recalculate next maintenance schedule
            $this->maintenanceScheduler->updateMaintenanceSchedule(
                $equipment,
                $data['maintenance_date'],
                (float) $data['meter_reading']
            );

            AuditLogService::log('maintenance_recorded', 'maintenance', $record->id);
        });

        return back()->with('success', 'Maintenance record added, spare parts deducted, and next service date recalculated successfully!');
    }

    public function spareParts()
    {
        $parts = SparePart::with('transactions.equipment')->paginate(15);
        return view('admin.maintenance.spare_parts', compact('parts'));
    }

    public function storeSparePart(Request $request)
    {
        $data = $request->validate([
            'part_name' => ['required', 'string', 'max:255'],
            'part_code' => ['required', 'string', 'max:50', 'unique:spare_parts,part_code'],
            'category' => ['required', 'string'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'min_stock_threshold' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:20'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
        ]);

        SparePart::create($data);

        return back()->with('success', 'Spare part added to inventory successfully!');
    }
}
