<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;

class BookingConflictPreventionService
{
    /**
     * Check if the equipment is available for the given date range.
     *
     * @param int $equipmentId
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @param int|null $excludeBookingId
     * @return bool
     */
    public function isAvailable(
        int $equipmentId,
        string $startDate,
        string $endDate,
        ?int $excludeBookingId = null
    ): bool {
        $equipment = Equipment::find($equipmentId);
        if (!$equipment || in_array($equipment->status, ['maintenance', 'service', 'damaged', 'under_repair', 'unavailable', 'retired'])) {
            return false;
        }

        $query = Booking::where('equipment_id', $equipmentId)
            ->whereIn('booking_status', [
                'requested',
                'pending_approval',
                'approved',
                'payment_pending',
                'confirmed',
                'delivery_pending',
                'delivered',
                'rental_started',
                'rental_active',
                'on_rent',
            ])
            ->where(function ($q) use ($startDate, $endDate) {
                // Overlapping logic: (startA <= endB) and (endA >= startB)
                $q->where('rental_start_date', '<=', $endDate)
                  ->where('rental_end_date', '>=', $startDate);
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return !$query->exists();
    }

    /**
     * Attempt to reserve or book equipment safely under a DB transaction with pessimistic locking.
     *
     * @param callable $callback
     * @return mixed
     */
    public function runInTransaction(callable $callback)
    {
        return DB::transaction($callback, 5);
    }
}
