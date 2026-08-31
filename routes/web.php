<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\CallBookingController;
use App\Http\Controllers\Admin\EquipmentManagementController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Admin\TrackingDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\EquipmentCatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OwnerDashboardController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/equipment', [EquipmentCatalogController::class, 'index'])->name('equipment.index');
Route::get('/equipment/{slug}', [EquipmentCatalogController::class, 'show'])->name('equipment.show');
Route::post('/equipment/{id}/calculate-price', [EquipmentCatalogController::class, 'calculatePrice'])->name('equipment.calculate-price');

// Authentication (Rate Limited)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick.login')->middleware('throttle:20,1');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Customer Booking Flow
    Route::get('/equipment/{id}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{id}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Customer Portal (role: customer)
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bookings', [CustomerDashboardController::class, 'bookings'])->name('bookings');
        Route::get('/bookings/{id}', [CustomerDashboardController::class, 'showBooking'])->name('bookings.show');
        Route::get('/tracking/{equipmentId}', [CustomerDashboardController::class, 'tracking'])->name('tracking');
        Route::get('/invoices', [CustomerDashboardController::class, 'invoices'])->name('invoices');
        Route::get('/invoices/{id}', [CustomerDashboardController::class, 'showInvoice'])->name('invoices.show');
        Route::post('/reviews', [CustomerDashboardController::class, 'storeReview'])->name('reviews.store');
        Route::get('/support', [CustomerDashboardController::class, 'supportTickets'])->name('support');
        Route::post('/support', [CustomerDashboardController::class, 'storeSupportTicket'])->name('support.store');
    });

    // Owner Portal (role: owner)
    Route::prefix('owner')->name('owner.')->middleware('role:owner,super_admin,admin')->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/equipment', [OwnerDashboardController::class, 'myEquipment'])->name('equipment');
        Route::get('/equipment/create', [OwnerDashboardController::class, 'createEquipment'])->name('equipment.create');
        Route::post('/equipment', [OwnerDashboardController::class, 'storeEquipment'])->name('equipment.store');
        Route::get('/requests', [OwnerDashboardController::class, 'requests'])->name('requests');
        Route::post('/requests/{id}/approve', [OwnerDashboardController::class, 'approveRequest'])->name('requests.approve');
        Route::post('/requests/{id}/reject', [OwnerDashboardController::class, 'rejectRequest'])->name('requests.reject');
    });

    // Admin & Super Admin Portal (role: admin, super_admin, staff)
    Route::prefix('admin')->name('admin.')->middleware('role:admin,super_admin,staff')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Equipment CRUD
        Route::resource('equipment', EquipmentManagementController::class);

        // Booking Lifecycle & Digital Inspections
        Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{id}', [BookingManagementController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{id}/status', [BookingManagementController::class, 'updateStatus'])->name('bookings.status');
        Route::post('/bookings/{id}/payments', [BookingManagementController::class, 'recordPayment'])->name('bookings.payment');
        Route::post('/bookings/{id}/handover', [BookingManagementController::class, 'startHandover'])->name('bookings.handover');
        Route::post('/rentals/{rentalId}/return', [BookingManagementController::class, 'completeReturn'])->name('rentals.return');

        // Phone Order / Call Booking
        Route::get('/call-booking', [CallBookingController::class, 'create'])->name('call_booking.create');
        Route::post('/call-booking', [CallBookingController::class, 'store'])->name('call_booking.store');

        // Real-time GPS Tracking Dashboard
        Route::get('/tracking', [TrackingDashboardController::class, 'index'])->name('tracking.index');
        Route::get('/tracking/{id}/coordinates', [TrackingDashboardController::class, 'getEquipmentCoordinates'])->name('tracking.coordinates');

        // Maintenance & Spare Parts
        Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::post('/maintenance', [MaintenanceController::class, 'storeMaintenance'])->name('maintenance.store');
        Route::get('/spare-parts', [MaintenanceController::class, 'spareParts'])->name('spare_parts.index');
        Route::post('/spare-parts', [MaintenanceController::class, 'storeSparePart'])->name('spare_parts.store');

        // Analytics & Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export_csv');

        // Support Tickets & Audit Trail
        Route::get('/support', [AdminSupportTicketController::class, 'index'])->name('support.index');
        Route::get('/support/{id}', [AdminSupportTicketController::class, 'show'])->name('support.show');
        Route::post('/support/{id}/reply', [AdminSupportTicketController::class, 'reply'])->name('support.reply');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');

        // New Enterprise Modules:
        // 1. Farmers & Customers CRM
        Route::get('/customers', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'index'])->name('customers.index');
        Route::get('/customers/{id}', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'show'])->name('customers.show');
        Route::post('/customers/{id}/toggle-status', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'toggleStatus'])->name('customers.toggle_status');
        Route::post('/customers/{id}/verify-kyc', [\App\Http\Controllers\Admin\CustomerManagementController::class, 'verifyKyc'])->name('customers.verify_kyc');

        // 2. Equipment Partner Owners & Payout Settlements
        Route::get('/owners', [\App\Http\Controllers\Admin\OwnerSettlementController::class, 'index'])->name('owners.index');
        Route::get('/owners/{id}', [\App\Http\Controllers\Admin\OwnerSettlementController::class, 'show'])->name('owners.show');
        Route::post('/owners/{id}/payout', [\App\Http\Controllers\Admin\OwnerSettlementController::class, 'recordPayout'])->name('owners.payout');

        // 3. DGCA Drone Pilots & Certified Operators Registry
        Route::get('/operators', [\App\Http\Controllers\Admin\OperatorManagementController::class, 'index'])->name('operators.index');
        Route::get('/operators/{id}', [\App\Http\Controllers\Admin\OperatorManagementController::class, 'show'])->name('operators.show');
        Route::post('/operators/{id}/toggle-duty', [\App\Http\Controllers\Admin\OperatorManagementController::class, 'toggleDuty'])->name('operators.toggle_duty');

        // 4. Financials, Invoices & Security Deposit Ledger
        Route::get('/finances', [\App\Http\Controllers\Admin\FinanceManagementController::class, 'index'])->name('finances.index');
        Route::post('/finances/refund', [\App\Http\Controllers\Admin\FinanceManagementController::class, 'recordRefund'])->name('finances.refund');

        // 5. Promo Coupons & Peak-Season Surge Pricing Manager
        Route::get('/promotions', [\App\Http\Controllers\Admin\PromotionManagementController::class, 'index'])->name('promotions.index');
        Route::post('/promotions/coupons', [\App\Http\Controllers\Admin\PromotionManagementController::class, 'storeCoupon'])->name('promotions.coupons.store');

        // 6. WhatsApp & SMS Agri Broadcast Notifications Center
        Route::get('/broadcasts', [\App\Http\Controllers\Admin\BroadcastNotificationController::class, 'index'])->name('broadcasts.index');
        Route::post('/broadcasts/send', [\App\Http\Controllers\Admin\BroadcastNotificationController::class, 'send'])->name('broadcasts.send');

        // 7. Full User & Staff Management CRUD
        Route::resource('users', \App\Http\Controllers\Admin\UserManagementController::class);
        Route::post('/users/{id}/toggle-status', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])->name('users.toggle_status');
    });
});
