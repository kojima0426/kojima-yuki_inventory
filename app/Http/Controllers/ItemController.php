<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        // 検索する商品名を受け取る
        $name = $request->query('name');
        // 商品コードの昇順に並べる
        $itemQuery = Item::with(['category', 'supplier'])->orderBy('item_code', 'asc');


        // カテゴリの選択肢を取得
        $categories = Category::all();
        // 選んだカテゴリで絞り込む
        if ($request->filled('category')) {
            $itemQuery->where('category_id', '=', $request->query('category'));
        }

        // 仕入先の選択肢を取得
        $suppliers = Supplier::all();
        // 選んだ仕入先で絞り込む
        if ($request->filled('supplier')) {
            $itemQuery->where('supplier_id', '=', $request->query('supplier'));
        }


        // 商品名を含む商品に絞り込む
        if ($request->filled('name')) {
            $itemQuery->where('name', 'like', '%' . $name . '%');
        }

        // チェック時は在庫数が発注点以下の商品に絞り込む
        if ($request->query('low_stock') === '1') {
            $itemQuery->whereColumn('stock', '<=', 'reorder_point');
        }

        // 1ページ10件で取得し、ページリンクに検索条件を引き継ぐ
        $items = $itemQuery->paginate(10)->withQueryString();

        // 商品一覧画面にデータを渡す
        return view('items.index', ['items' => $items,'categories' => $categories,'suppliers' => $suppliers]);
    }

    public function show(Item $item)
    {

        $stockMovements = $item->stockMovements()->with('user')->latest('created_at')->take(10)->get();
        return view('items.show', ['item' => $item,'stockMovements' => $stockMovements]);
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('items.create', ['categories' => $categories,'suppliers' => $suppliers]);
    }

    public function store(StoreItemRequest $request)
    {
        $itemAttributes = $request->validated();
        if ($request->hasFile('image_path')) {
            $image = $request->file('image_path');
            $path = $image->store('items', 'public');
            $itemAttributes['image_path'] = $path;
        }

        $item = Item::create($itemAttributes);
        return redirect()->route('items.index')->with('success', '商品が登録されました。');
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('items.edit', ['item' => $item,'categories' => $categories,'suppliers' => $suppliers]);
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $itemAttributes = $request->validated();
        $oldImagePath = $item->image_path;
        unset($itemAttributes['image_path'], $itemAttributes['remove_image']);

        if ($request->hasFile('image_path')) {
            $itemAttributes['image_path'] = $request->file('image_path')->store('items', 'public');
        } elseif ($request->boolean('remove_image')) {
            $itemAttributes['image_path'] = null;
        }

        $item->update($itemAttributes);

        if ($oldImagePath && array_key_exists('image_path', $itemAttributes) && $oldImagePath !== $itemAttributes['image_path']) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('items.show', $item->id)->with('success', '商品が編集されました。');
    }

    public function destroy(Item $item)
    {

        if ($item->stockMovements()->exists()) {
            return redirect()->route('items.index')->with('error', '入出庫履歴があるため削除できません。');
        }
        $imagePath = $item->image_path;
        $item->delete();

        // 商品の削除に成功してから、画像ファイルも削除する
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('items.index')->with('success', '商品が削除されました。');
    }
}
