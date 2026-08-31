<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Rental;
use Carbon\Carbon;

class InvoiceGeneratorService
{
    /**
     * Generate an invoice for a booking.
     */
    public function generateForBooking(Booking $booking): Invoice
    {
        $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad((string) (Invoice::count() + 1), 5, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'booking_id' => $booking->id,
            'customer_id' => $booking->customer_id,
            'invoice_type' => 'rental',
            'subtotal' => $booking->base_rental_amount + $booking->delivery_charge + $booking->pickup_charge + $booking->operator_charge,
            'tax_amount' => $booking->tax_amount,
            'discount_amount' => $booking->discount_amount,
            'total_amount' => $booking->total_amount,
            'paid_amount' => $booking->paid_amount,
            'balance_amount' => $booking->balance_amount,
            'due_date' => $booking->rental_start_date,
            'status' => $booking->balance_amount <= 0 ? 'paid' : ($booking->paid_amount > 0 ? 'partially_paid' : 'issued'),
        ]);

        // Add line items
        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'description' => "Rental: {$booking->equipment->name} ({$booking->rental_start_date->format('d M')} to {$booking->rental_end_date->format('d M Y')})",
            'quantity' => $booking->duration_value,
            'unit_price' => $booking->base_rental_amount / max(1, $booking->duration_value),
            'tax_rate' => 18.00,
            'total' => $booking->base_rental_amount,
        ]);

        if ($booking->delivery_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => 'Delivery Transport Charge',
                'quantity' => 1,
                'unit_price' => $booking->delivery_charge,
                'tax_rate' => 18.00,
                'total' => $booking->delivery_charge,
            ]);
        }

        if ($booking->operator_charge > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => 'Certified Equipment Operator Fee',
                'quantity' => 1,
                'unit_price' => $booking->operator_charge,
                'tax_rate' => 18.00,
                'total' => $booking->operator_charge,
            ]);
        }

        if ($booking->security_deposit > 0) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => 'Refundable Security Deposit',
                'quantity' => 1,
                'unit_price' => $booking->security_deposit,
                'tax_rate' => 0.00,
                'total' => $booking->security_deposit,
            ]);
        }

        return $invoice;
    }
}
