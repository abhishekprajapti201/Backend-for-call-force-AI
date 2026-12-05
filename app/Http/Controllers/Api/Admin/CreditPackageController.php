<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditPackage;
use Illuminate\Http\Request;

class CreditPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = CreditPackage::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $packages = $query->latest()->paginate(
            min((int) $request->input('per_page', 10), 100)
        );

        return response()->json($packages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1',
            'bonus_credits' => 'nullable|integer|min:0',
            'price' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['bonus_credits'] = $validated['bonus_credits'] ?? 0;

        $package = CreditPackage::create($validated);

        return response()->json([
            'message' => 'Credit package created successfully',
            'data' => $package,
        ], 201);
    }

    public function show(CreditPackage $creditPackage)
    {
        return response()->json([
            'data' => $creditPackage,
        ]);
    }

    public function update(Request $request, CreditPackage $creditPackage)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'sometimes|required|integer|min:1',
            'bonus_credits' => 'nullable|integer|min:0',
            'price' => 'sometimes|required|numeric|min:0.01',
            'currency' => 'sometimes|required|string|size:3',
            'status' => 'sometimes|required|in:active,inactive',
        ]);

        $creditPackage->update($validated);

        return response()->json([
            'message' => 'Credit package updated successfully',
            'data' => $creditPackage->fresh(),
        ]);
    }

    public function toggleStatus(CreditPackage $creditPackage)
    {
        $creditPackage->status = $creditPackage->status === 'active'
            ? 'inactive'
            : 'active';

        $creditPackage->save();

        return response()->json([
            'message' => 'Package status updated successfully',
            'data' => $creditPackage,
        ]);
    }

    public function destroy(CreditPackage $creditPackage)
    {
        $creditPackage->delete();

        return response()->json([
            'message' => 'Credit package deleted successfully',
        ]);
    }
}
