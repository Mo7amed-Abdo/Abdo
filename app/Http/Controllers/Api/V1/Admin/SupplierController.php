<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Supplier::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $suppliers = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($suppliers);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'type' => 'in:factory,supplier',
            'cut_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $validated['is_active'] = true;

        $supplier = Supplier::create($validated);

        return response()->json([
            'message' => 'Supplier created',
            'supplier' => $supplier,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $supplier = Supplier::with('products')->findOrFail($id);
        return response()->json($supplier);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:suppliers,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'type' => 'in:factory,supplier',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'cut_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $supplier->update($validated);

        return response()->json([
            'message' => 'Supplier updated',
            'supplier' => $supplier,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Supplier::findOrFail($id)->delete();
        return response()->json(['message' => 'Supplier deleted']);
    }
}
