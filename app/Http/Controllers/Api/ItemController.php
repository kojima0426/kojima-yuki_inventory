<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');
        if ($request->query('low_stock') === '1') {
            $query->whereColumn('stock', '<=', 'reorder_point');
        }
        $items = $query->orderBy('stock')->orderBy('id')->get();
        $stockItems = [];
        foreach ($items as $item) {
            $stockItems[] = [
            'id' => $item->id,
            'item_code' => $item->item_code,
            'category' => $item->category->name,
            'name' => $item->name,
            'stock' => $item->stock,
            'reorder_point' => $item->reorder_point,
            'is_low_stock' => $item->stock <= $item->reorder_point,
            ];
        }
        return response()->json(['data' => $stockItems]);
    }
}
