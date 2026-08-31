<?php

namespace Tests\Unit;

use App\Models\Equipment;
use App\Models\EquipmentPricing;
use App\Services\RentalPriceCalculatorService;
use Tests\TestCase;

class RentalPriceCalculatorTest extends TestCase
{
    public function test_daily_price_calculation_with_tax_and_deposit(): void
    {
        $calculator = new RentalPriceCalculatorService();

        $equipment = new Equipment(['name' => 'Test Tractor']);
        $equipment->id = 1;

        $pricing = new EquipmentPricing([
            'daily_rate' => 4000.00,
            'hourly_rate' => 600.00,
            'security_deposit' => 10000.00,
            'delivery_base_charge' => 500.00,
            'delivery_per_km_charge' => 20.00,
            'operator_daily_charge' => 700.00,
            'tax_percentage' => 18.00,
        ]);
        $equipment->setRelation('pricing', $pricing);

        $result = $calculator->calculate(
            $equipment,
            '2026-09-01',
            '2026-09-03', // 3 days
            '08:00',
            '18:00',
            'daily',
            10.0, // 10 km distance -> 500 + 200 = 700 delivery
            true // operator included -> 700 * 3 = 2100
        );

        $this->assertEquals(3, $result['days_count']);
        $this->assertEquals(12000.00, $result['base_rental_amount']); // 4000 * 3
        $this->assertEquals(700.00, $result['delivery_charge']); // 500 + 200
        $this->assertEquals(2100.00, $result['operator_charge']); // 700 * 3
        $this->assertEquals(10000.00, $result['security_deposit']);

        $subtotal = 12000.00 + 700.00 + 2100.00; // 14800
        $this->assertEquals(14800.00, $result['subtotal']);

        $expectedTax = round((14800.00 * 18) / 100, 2); // 2664.00
        $this->assertEquals($expectedTax, $result['tax_amount']);

        $expectedGrandTotal = 14800.00 + 2664.00 + 10000.00; // 27464.00
        $this->assertEquals($expectedGrandTotal, $result['total_amount']);
    }

    public function test_drone_spraying_per_acre_calculation(): void
    {
        $calculator = new RentalPriceCalculatorService();

        $drone = new Equipment(['name' => 'DJI Agras T40 Drone']);
        $drone->id = 4;
        $drone->is_drone = true;

        $pricing = new EquipmentPricing([
            'daily_rate' => 8500.00,
            'per_acre_rate' => 450.00,
            'security_deposit' => 5000.00,
            'delivery_base_charge' => 400.00,
            'delivery_per_km_charge' => 0.00,
            'pilot_charge_per_acre' => 60.00,
            'tax_percentage' => 18.00,
        ]);
        $drone->setRelation('pricing', $pricing);

        $result = $calculator->calculate(
            $drone,
            '2026-09-01',
            '2026-09-01',
            '06:00',
            '11:00',
            'acre', // per-acre calculation
            0.0,
            false,
            0.0,
            15.0, // 15 acres
            true // DGCA pilot included -> 60 * 15 = 900
        );

        $this->assertEquals(15.0, $result['duration_value']);
        $this->assertEquals(6750.00, $result['base_rental_amount']); // 450 * 15
        $this->assertEquals(900.00, $result['operator_charge']); // Pilot 60 * 15
        $this->assertEquals(400.00, $result['delivery_charge']);
        $this->assertEquals(5000.00, $result['security_deposit']);

        $subtotal = 6750.00 + 900.00 + 400.00; // 8050.00
        $this->assertEquals(8050.00, $result['subtotal']);

        $expectedTax = round((8050.00 * 18) / 100, 2); // 1449.00
        $this->assertEquals(1449.00, $result['tax_amount']);

        $expectedTotal = 8050.00 + 1449.00 + 5000.00; // 14499.00
        $this->assertEquals(14499.00, $result['total_amount']);
    }
}
