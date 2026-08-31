<?php

namespace App\Services;

use App\Models\Equipment;
use Carbon\Carbon;

class RentalPriceCalculatorService
{
    /**
     * Calculate comprehensive rental pricing server-side.
     *
     * @param Equipment $equipment
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @param string|null $startTime (H:i)
     * @param string|null $endTime (H:i)
     * @param string $durationType (hourly, half_day, daily, weekly, monthly)
     * @param float $deliveryDistanceKm
     * @param bool $includeOperator
     * @param float $discountPercent
     * @return array
     */
    public function calculate(
        Equipment $equipment,
        string $startDate,
        string $endDate,
        ?string $startTime = '08:00',
        ?string $endTime = '18:00',
        string $durationType = 'daily',
        float $deliveryDistanceKm = 0.0,
        bool $includeOperator = false,
        float $discountPercent = 0.0,
        float $fieldAcreage = 0.0,
        bool $includePilot = false
    ): array {
        $pricing = $equipment->pricing;

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        if ($end->lt($start)) {
            $end = $start->copy();
        }

        $daysDiff = max(1, $start->diffInDays($end) + 1);

        $baseRate = 0.0;
        $calculatedDurationValue = 1.0;

        switch ($durationType) {
            case 'acre':
            case 'per_acre':
                $acreage = max(1, $fieldAcreage > 0 ? $fieldAcreage : 1);
                $calculatedDurationValue = $acreage;
                $perAcreRate = $pricing ? (float) ($pricing->per_acre_rate ?? ($pricing->daily_rate ? $pricing->daily_rate / 10 : 400)) : 400.0;
                $baseRate = $perAcreRate * $acreage;
                break;

            case 'hourly':
                $startDateTime = Carbon::parse("$startDate $startTime");
                $endDateTime = Carbon::parse("$endDate $endTime");
                if ($endDateTime->lte($startDateTime)) {
                    $endDateTime = $startDateTime->copy()->addHours(2);
                }
                $hoursDiff = max(1, ceil($startDateTime->diffInMinutes($endDateTime) / 60));
                $calculatedDurationValue = $hoursDiff;
                $hourlyRate = $pricing ? (float) ($pricing->hourly_rate ?? 0) : 0.0;
                $baseRate = $hourlyRate * $hoursDiff;
                break;

            case 'half_day':
                $calculatedDurationValue = $daysDiff;
                $halfDayRate = $pricing ? (float) ($pricing->half_day_rate ?? ($pricing->daily_rate ? $pricing->daily_rate * 0.6 : 0)) : 0.0;
                $baseRate = $halfDayRate * $daysDiff;
                break;

            case 'weekly':
                $weeks = ceil($daysDiff / 7);
                $calculatedDurationValue = $weeks;
                $weeklyRate = $pricing ? (float) ($pricing->weekly_rate ?? ($pricing->daily_rate ? $pricing->daily_rate * 6 : 0)) : 0.0;
                $baseRate = $weeklyRate * $weeks;
                break;

            case 'monthly':
                $months = ceil($daysDiff / 30);
                $calculatedDurationValue = $months;
                $monthlyRate = $pricing ? (float) ($pricing->monthly_rate ?? ($pricing->daily_rate ? $pricing->daily_rate * 22 : 0)) : 0.0;
                $baseRate = $monthlyRate * $months;
                break;

            case 'daily':
            default:
                $calculatedDurationValue = $daysDiff;
                $dailyRate = $pricing ? (float) ($pricing->daily_rate ?? 0) : 0.0;
                $baseRate = $dailyRate * $daysDiff;
                break;
        }

        // Delivery Charges
        $deliveryCharge = 0.0;
        $pickupCharge = 0.0;
        if ($pricing) {
            $baseDelivery = (float) $pricing->delivery_base_charge;
            $perKm = (float) $pricing->delivery_per_km_charge;
            $deliveryCharge = $baseDelivery + ($perKm * $deliveryDistanceKm);
            $pickupCharge = (float) $pricing->pickup_base_charge;
        }

        // Operator / DGCA Pilot Charges
        $operatorCharge = 0.0;
        if (($includeOperator || $includePilot) && $pricing) {
            if ($durationType === 'acre' || $durationType === 'per_acre') {
                $pilotPerAcre = (float) ($pricing->pilot_charge_per_acre ?? 50.00);
                $operatorCharge = $pilotPerAcre * $calculatedDurationValue;
            } elseif ($pricing->operator_daily_charge > 0) {
                $operatorCharge = (float) $pricing->operator_daily_charge * $daysDiff;
            }
        }

        // Security Deposit
        $securityDeposit = $pricing ? (float) $pricing->security_deposit : 0.0;

        // Subtotal (Rental + Delivery + Pickup + Operator)
        $subtotal = $baseRate + $deliveryCharge + $pickupCharge + $operatorCharge;

        // Discount
        $discountAmount = 0.0;
        if ($discountPercent > 0) {
            $discountAmount = round(($baseRate * min(100, $discountPercent)) / 100, 2);
        }

        $taxableAmount = max(0, $subtotal - $discountAmount);

        // Tax (GST / VAT)
        $taxPercentage = $pricing ? (float) $pricing->tax_percentage : 18.00;
        $taxAmount = round(($taxableAmount * $taxPercentage) / 100, 2);

        // Total
        $totalAmount = $taxableAmount + $taxAmount + $securityDeposit;

        return [
            'equipment_id' => $equipment->id,
            'equipment_name' => $equipment->name,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_type' => $durationType,
            'duration_value' => $calculatedDurationValue,
            'days_count' => $daysDiff,
            'base_rental_amount' => round($baseRate, 2),
            'delivery_charge' => round($deliveryCharge, 2),
            'pickup_charge' => round($pickupCharge, 2),
            'operator_charge' => round($operatorCharge, 2),
            'security_deposit' => round($securityDeposit, 2),
            'subtotal' => round($subtotal, 2),
            'discount_amount' => round($discountAmount, 2),
            'tax_percentage' => $taxPercentage,
            'tax_amount' => round($taxAmount, 2),
            'total_amount' => round($totalAmount, 2),
        ];
    }
}
