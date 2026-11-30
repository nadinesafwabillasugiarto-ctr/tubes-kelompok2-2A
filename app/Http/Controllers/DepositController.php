<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(): View
    {
        $deposits = Deposit::with(['user', 'wasteCategory'])
            ->latest()
            ->get();

        $totalWeightKg = $deposits->sum('weight_kg');
        $totalPointsEarned = $deposits->sum('points_earned');

        return view('deposits.index', compact(
            'deposits',
            'totalWeightKg',
            'totalPointsEarned'
        ));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $wasteCategories = WasteCategory::orderBy('name')->get();

        return view('deposits.create', compact('users', 'wasteCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'weight_kg' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $category = WasteCategory::findOrFail($validated['waste_category_id']);
        $pointsPerKg = $category->points_per_kg ?? $category->point_per_kg ?? 0;
        $pointsEarned = (int) round((float) $validated['weight_kg'] * (float) $pointsPerKg);

        $deposit = Deposit::create([
            'user_id' => $validated['user_id'],
            'waste_category_id' => $validated['waste_category_id'],
            'weight_kg' => $validated['weight_kg'],
            'points_earned' => $pointsEarned,
            'notes' => $validated['notes'] ?? null,
        ]);

        if (isset($deposit->user->points)) {
            $deposit->user->increment('points', $pointsEarned);
        }

        return redirect()
            ->route('deposits.index')
            ->with('success', 'Setoran sampah berhasil dicatat.');
    }
}