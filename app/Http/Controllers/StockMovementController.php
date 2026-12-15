<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Http\Requests\StoreStockMovementRequest;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function create(Item $item)
    {
        return view('stock_movements.create', ['item' => $item,]);
    }



    public function store(StoreStockMovementRequest $request, Item $item)
    {
        $movementAttributes = $request->validated();

        return DB::transaction(function () use ($item, $movementAttributes, $request) {

            $currentItem = Item::lockForUpdate()->findOrFail($item->id);
            $previousStock = $currentItem->stock;
            if ($movementAttributes['quantity'] > $currentItem->stock && $movementAttributes['type'] === 'out') {
                return redirect()->back()->withErrors(['quantity' => "在庫が不足しています（現在の在庫：{$previousStock}個）"])->withInput();
            }

            if ($movementAttributes['type'] === 'in') {
                $currentItem->stock += $movementAttributes['quantity'];
            } else {
                $currentItem->stock -= $movementAttributes['quantity'];
            }
            $currentItem->save();
            $currentItem->stockMovements()->create(['type' => $movementAttributes['type'],
                'quantity' => $movementAttributes['quantity'],'note' => $movementAttributes['note'] ?? null,'user_id' => $request->user()->id,
            ]);
            $movementLabel = $movementAttributes['type'] === 'in' ? '入庫' : '出庫';
            return redirect()->route('items.show', $currentItem->id)
                ->with('success', "{$movementLabel}を登録しました（在庫：{$previousStock}個 → {$currentItem->stock}個）");

        });
    }

    public function index()
    {
        //入出庫日時を新しい順に並べる
        $movementQuery = StockMovement::with(['item', 'user'])->orderBy('created_at', 'desc');
        // 1ページ20件で取得し、ページリンクに引き継ぐ
        $stockMovements = $movementQuery->paginate(20);

        return view('stock_movements.index', ['stockMovements' => $stockMovements]);
    }
}
