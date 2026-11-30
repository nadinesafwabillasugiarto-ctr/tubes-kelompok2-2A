<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class RedemptionController extends Controller
{
    private function resolvePointsColumn(User $user): string
    {
        if (array_key_exists('points_balance', $user->getAttributes())) {
            return 'points_balance';
        }

        if (array_key_exists('points', $user->getAttributes())) {
            return 'points';
        }

        return 'points_balance';
    }

    public function index()
    {
        if (Schema::hasTable('deposits')) {
            $depositUserIds = Deposit::query()
                ->whereNotNull('user_id')
                ->distinct()
                ->pluck('user_id');

            $users = $depositUserIds->isNotEmpty()
                ? User::whereIn('id', $depositUserIds)->orderBy('name')->get()
                : User::orderBy('name')->get();
        } else {
            $users = User::orderBy('name')->get();
        }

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

        DB::transaction(function () use ($validated) {
            $user = User::lockForUpdate()->findOrFail($validated['user_id']);
            $item = RewardItem::lockForUpdate()->findOrFail($validated['reward_item_id']);
            $quantity = (int) $validated['quantity'];
            $totalPoints = $item->points_required * $quantity;
            $pointsColumn = $this->resolvePointsColumn($user);
            $currentBalance = (int) ($user->{$pointsColumn} ?? 0);

            if ($item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$item->name} tidak mencukupi (tersisa {$item->stock} unit).",
                ]);
            }

            if ($currentBalance < $totalPoints) {
                throw ValidationException::withMessages([
                    'user_id' => "Saldo poin {$user->name} tidak mencukupi (dibutuhkan {$totalPoints} poin, saldo {$currentBalance} poin).",
                ]);
            }

            $item->decrement('stock', $quantity);
            $user->decrement($pointsColumn, $totalPoints);

            Redemption::create([
                'user_id' => $user->id,
                'reward_item_id' => $item->id,
                'quantity' => $quantity,
                'total_points_used' => $totalPoints,
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Penukaran poin berhasil diproses, saldo dan stok telah diperbarui.');
    }

    public function destroy(Redemption $redemption)
    {
        DB::transaction(function () use ($redemption) {
            $redemption->loadMissing(['user', 'rewardItem']);

            if ($redemption->rewardItem) {
                $redemption->rewardItem->increment('stock', $redemption->quantity);
            }

            if ($redemption->user && $redemption->status !== 'cancelled') {
                $pointsColumn = $this->resolvePointsColumn($redemption->user);
                $redemption->user->increment($pointsColumn, $redemption->total_points_used);
            }

            $redemption->delete();
        });

        return redirect()
            ->route('redemptions.index')
            ->with('success', 'Data transaksi penukaran dihapus dan saldo/stok dikembalikan.');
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