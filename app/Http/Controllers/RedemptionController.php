<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use App\Models\RewardItem;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    public function index()
    {
        $rewardItems = RewardItem::orderBy('name')->get();
        $redemptions = Redemption::with(['user', 'rewardItem'])->latest()->get();

        return view('redemptions.index', compact('rewardItems', 'redemptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reward_item_id' => ['required', 'exists:reward_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = RewardItem::findOrFail($validated['reward_item_id']);
        $totalPoints = $item->points_required * $validated['quantity'];

        Redemption::create([
            'user_id' => auth()->id(),
            'reward_item_id' => $item->id,
            'quantity' => $validated['quantity'],
            'total_points' => $totalPoints,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Pengajuan penukaran poin berhasil dibuat.');
    }

    public function destroy(Redemption $redemption)
    {
        $redemption->delete();

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Data transaksi penukaran berhasil dihapus.');
    }
}