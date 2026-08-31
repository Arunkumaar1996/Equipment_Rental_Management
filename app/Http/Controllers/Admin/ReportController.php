<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Expense;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Equipment Utilization Report
        $equipmentFleet = Equipment::withCount([
            'bookings' => function ($q) use ($startDate, $endDate) {
                $q->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
                  ->where('rental_start_date', '>=', $startDate)
                  ->where('rental_end_date', '<=', $endDate);
            },
        ])->get();

        $utilizationData = $equipmentFleet->map(function ($eq) use ($startDate, $endDate) {
            $rentedDays = (float) Booking::where('equipment_id', $eq->id)
                ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
                ->where('rental_start_date', '>=', $startDate)
                ->where('rental_end_date', '<=', $endDate)
                ->sum('duration_value');

            $totalPeriodDays = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
            $utilizationRate = round(min(100, ($rentedDays / $totalPeriodDays) * 100), 1);

            $revenue = (float) Booking::where('equipment_id', $eq->id)
                ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
                ->where('rental_start_date', '>=', $startDate)
                ->where('rental_end_date', '<=', $endDate)
                ->sum('base_rental_amount');

            $maintenanceCost = (float) MaintenanceRecord::where('equipment_id', $eq->id)
                ->whereBetween('maintenance_date', [$startDate, $endDate])
                ->sum('total_cost');

            return [
                'id' => $eq->id,
                'name' => $eq->name,
                'code' => $eq->equipment_code,
                'brand' => $eq->brand,
                'status' => $eq->status,
                'rented_days' => $rentedDays,
                'utilization_rate' => $utilizationRate,
                'revenue' => $revenue,
                'maintenance_cost' => $maintenanceCost,
                'net_earnings' => $revenue - $maintenanceCost,
            ];
        });

        // Financial Totals
        $totalRevenue = Payment::whereBetween('payment_date', ["$startDate 00:00:00", "$endDate 23:59:59"])
            ->where('payment_status', 'successful')
            ->sum('amount');

        $totalExpenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;

        return view('admin.reports.index', compact('startDate', 'endDate', 'utilizationData', 'totalRevenue', 'totalExpenses', 'netProfit'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $equipmentFleet = Equipment::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"Equipment_Utilization_Report_{$startDate}_to_{$endDate}.csv\"",
        ];

        return response()->stream(function () use ($equipmentFleet, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Equipment Code', 'Equipment Name', 'Brand', 'Status', 'Rented Days', 'Utilization %', 'Rental Revenue (INR)', 'Maintenance Cost (INR)', 'Net Profit (INR)']);

            $totalPeriodDays = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);

            foreach ($equipmentFleet as $eq) {
                $rentedDays = (float) Booking::where('equipment_id', $eq->id)
                    ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
                    ->where('rental_start_date', '>=', $startDate)
                    ->where('rental_end_date', '<=', $endDate)
                    ->sum('duration_value');

                $utilizationRate = round(min(100, ($rentedDays / $totalPeriodDays) * 100), 1);

                $revenue = (float) Booking::where('equipment_id', $eq->id)
                    ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
                    ->where('rental_start_date', '>=', $startDate)
                    ->where('rental_end_date', '<=', $endDate)
                    ->sum('base_rental_amount');

                $maintenanceCost = (float) MaintenanceRecord::where('equipment_id', $eq->id)
                    ->whereBetween('maintenance_date', [$startDate, $endDate])
                    ->sum('total_cost');

                fputcsv($file, [
                    $eq->equipment_code,
                    $eq->name,
                    $eq->brand,
                    $eq->status,
                    $rentedDays,
                    $utilizationRate . '%',
                    $revenue,
                    $maintenanceCost,
                    $revenue - $maintenanceCost,
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }
}
