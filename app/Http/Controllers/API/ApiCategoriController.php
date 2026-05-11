<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Http\JsonResponse;

class ApiCategoriController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Categories::query()
            ->select([
                'id',
                'name',
                'is_active',
                'created_at',
                'updated_at',
                'deleted_at',
            ])
            ->latest()
            ->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Categories',
            'data' => $categories,
        ]);
    }
}
