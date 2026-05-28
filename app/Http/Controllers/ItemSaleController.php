<?php

namespace App\Http\Controllers;

use App\Models\ItemSale;
use Illuminate\Http\Request;

class ItemSaleController extends Controller
{
    private function validationRules(): array
    {
        return [
            'item_code'    => ['required', 'max:6',  'regex:/^[A-Za-z0-9 _-]+$/'],
            'item_name'    => ['required', 'max:50', 'regex:/^[A-Za-z0-9 _-]+$/'],
            'quantity'     => ['nullable', 'numeric', 'min:0'],
            'expried_date' => ['nullable', 'date'],
            'note'         => ['nullable', 'string', 'max:60'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'item_code.required' => 'Item Code is required.',
            'item_code.max'      => 'Item Code must not exceed 6 characters.',
            'item_code.regex'    => 'Item Code must not contain special characters.',
            'item_name.required' => 'Item Name is required.',
            'item_name.max'      => 'Item Name must not exceed 50 characters.',
            'item_name.regex'    => 'Item Name must not contain special characters.',
            'quantity.numeric'   => 'Quantity must be a number.',
            'expried_date.date'  => 'Expired Date must be a valid date.',
            'note.max'           => 'Note must not exceed 60 characters.',
        ];
    }

    public function index()
    {
        $items = ItemSale::orderBy('id')->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        ItemSale::create($validated);
        return redirect()->route('items.index')->with('success', 'Item added successfully.');
    }

    public function edit(ItemSale $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, ItemSale $item)
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        $item->update($validated);
        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(ItemSale $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}