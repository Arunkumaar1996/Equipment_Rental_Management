<?php

namespace App\Services;

use App\Models\Equipment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MaintenanceSchedulerService
{
    /**
     * Recalculate and update next maintenance schedule after service/maintenance.
     */
    public function updateMaintenanceSchedule(
        Equipment $equipment,
        string $completedDate,
        float $currentMeterReading
    ): void {
        $daysInterval = $equipment->maintenance_interval_days ?: 90;
        $hoursInterval = $equipment->maintenance_interval_hours ?: 250;

        $nextDate = Carbon::parse($completedDate)->addDays($daysInterval);
        $nextMeter = $currentMeterReading + $hoursInterval;

        $equipment->update([
            'last_maintenance_date' => $completedDate,
            'next_maintenance_date' => $nextDate,
            'meter_reading' => $currentMeterReading,
        ]);
    }

    /**
     * Get list of equipment that are due or overdue for maintenance/service/document renewals.
     */
    public function getFleetAlerts(): array
    {
        $today = Carbon::today();
        $in15Days = Carbon::today()->addDays(15);

        $maintenanceDue = Equipment::whereNotNull('next_maintenance_date')
            ->where('next_maintenance_date', '<=', $in15Days)
            ->get();

        $serviceDue = Equipment::whereNotNull('next_service_date')
            ->where('next_service_date', '<=', $in15Days)
            ->get();

        $insuranceExpiring = Equipment::whereNotNull('insurance_expiry')
            ->where('insurance_expiry', '<=', $in15Days)
            ->get();

        return [
            'maintenance_due' => $maintenanceDue,
            'service_due' => $serviceDue,
            'insurance_expiring' => $insuranceExpiring,
            'total_alerts_count' => $maintenanceDue->count() + $serviceDue->count() + $insuranceExpiring->count(),
        ];
    }
}
