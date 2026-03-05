<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $items = Category::orderBy('name')->get();

        return response()->json([
            'message' => 'Categories retrieved',
            'data' => CategoryResource::collection($items),
        ]);
    }
}
