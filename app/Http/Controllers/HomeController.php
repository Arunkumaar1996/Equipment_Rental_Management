<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = EquipmentCategory::withCount('equipment')
            ->where('is_active', true)
            ->get();

        $featuredEquipment = Equipment::with(['category', 'primaryImage', 'pricing'])
            ->available()
            ->featured()
            ->take(6)
            ->get();

        if ($featuredEquipment->isEmpty()) {
            $featuredEquipment = Equipment::with(['category', 'primaryImage', 'pricing'])
                ->available()
                ->take(6)
                ->get();
        }

        $latestEquipment = Equipment::with(['category', 'primaryImage', 'pricing'])
            ->available()
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'total_equipment' => Equipment::count(),
            'total_farmers' => User::where('role', 'customer')->count(),
            'active_rentals' => Equipment::where('status', 'on_rent')->count(),
            'satisfaction_rate' => '99.4%',
        ];

        $reviews = Review::with(['customer', 'equipment'])
            ->where('is_approved', true)
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('categories', 'featuredEquipment', 'latestEquipment', 'stats', 'reviews'));
    }
}
