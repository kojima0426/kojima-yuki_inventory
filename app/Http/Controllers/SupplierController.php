<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('id', 'asc')->withCount('items')->get();
        return view('suppliers.index', ['suppliers' => $suppliers]);
    }

    public function destroy(Supplier $supplier)
    {

        if ($supplier->items()->exists()) {
            return redirect()->route('suppliers.index')->with('error', 'この仕入先を使っている商品があるため削除できません。');
        }
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', '仕入先が削除されました。');
    }

    public function create()
    {
        return view('suppliers.form', ['supplier' => null]);
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.form', ['supplier' => $supplier]);
    }

    public function store(StoreSupplierRequest $request)
    {
        $supplierAttributes = $request->validated();
        Supplier::create($supplierAttributes);

        return redirect()->route('suppliers.index')->with('success', '仕入先が登録されました。');
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $supplierAttributes = $request->validated();
        $supplier->update($supplierAttributes);

        return redirect()->route('suppliers.index')->with('success', '仕入先が編集されました。');
    }

}
