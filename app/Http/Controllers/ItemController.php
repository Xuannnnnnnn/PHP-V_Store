<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Hiển thị danh sách
    public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    // Hiển thị form thêm mới
    public function create()
    {
        return view('items.create');
    }

    // Lưu dữ liệu thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'item_code' => 'required|regex:/^[A-Za-z0-9]+$/',
            'item_name' => 'required|regex:/^[A-Za-z0-9\s]+$/',
            'quantity'  => 'required|numeric|min:0',
            'expired_date' => 'nullable|date',
            'note' => 'nullable|string|max:60',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')->with('success', 'Item added successfully!');
    }

    // Hiển thị form chỉnh sửa
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('items.edit', compact('item'));
    }

    // Cập nhật dữ liệu
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_code' => 'required|regex:/^[A-Za-z0-9]+$/',
            'item_name' => 'required|regex:/^[A-Za-z0-9\s]+$/',
            'quantity'  => 'required|numeric|min:0',
            'expired_date' => 'nullable|date',
            'note' => 'nullable|string|max:60',
        ]);

        $item = Item::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'Item updated successfully!');
    }

    // Xóa bản ghi
    public function destroy($id)
{
    $item = Item::findOrFail($id);
    $item->delete();
    return redirect()->route('items.index')->with('success', 'Item deleted successfully!');
}

}
