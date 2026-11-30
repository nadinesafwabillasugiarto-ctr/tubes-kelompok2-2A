<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        $rewardItems = RewardItem::orderBy('name')->get();
        $redemptions = Redemption::with(['user', 'rewardItem'])->latest()->get();

        return view('redemptions.index', compact('users', 'rewardItems', 'redemptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'reward_item_id' => ['required', 'exists:reward_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = RewardItem::findOrFail($validated['reward_item_id']);
        $totalPoints = $item->points_required * $validated['quantity'];

        Redemption::create([
            'user_id' => $validated['user_id'],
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

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'points_required' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        RewardItem::create($validated);

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Item katalog hadiah berhasil ditambahkan.');
    }

    public function destroyItem(RewardItem $rewardItem)
    {
        $rewardItem->delete();

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Item katalog hadiah berhasil dihapus.');
    }
}