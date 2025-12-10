<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    // public function index(): JsonResponse
    // {
    //     //
    // }

    public function store(Request $request): JsonResponse
    {
        // validasi input
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        // simpan ke database
        $product = Product::create($validated);

        // return response
        return response()->json(
            [
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'data' => $product
            ],
            201
        );
    }
}
