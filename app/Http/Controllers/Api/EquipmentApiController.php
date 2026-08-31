<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipmentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Equipment::with(['category', 'primaryImage', 'pricing'])->available();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        $equipment = $query->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'Equipment list retrieved successfully',
            'data' => $equipment,
            'errors' => null,
        ]);
    }

    public function show($id): JsonResponse
    {
        $equipment = Equipment::with([
            'category',
            'subCategory',
            'images',
            'documents',
            'pricing',
            'owner',
            'reviews.customer',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Equipment details retrieved successfully',
            'data' => $equipment,
            'errors' => null,
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = EquipmentCategory::with('subCategories')->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved successfully',
            'data' => $categories,
            'errors' => null,
        ]);
    }
}
