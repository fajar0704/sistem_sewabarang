<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::paginate(10);
        return view('admin.item.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::get();
        return view('admin.item.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'foto' => 'image|mimes:jpg,png,jpeg',

        ]);

        $foto = $request->file('foto')->store('', 'public');

        // Item::create([
        //     'name' => $request->name,
        //     'description' => $request->description,
        //     'quantity' => $request->quantity,
        //     'price' => str_replace(".", "", $request->price),
        //     'foto' => $foto,

        // ]);

        $item = New Item;

        $item->name = $request->name;
        $item->category_id = $request->category;
        $item->description = $request->description;
        $item->quantity = $request->quantity;
        $item->price = str_replace(".", "", $request->price);
        $item->foto = $foto;

        $item->save();

        return redirect()->route('admin.item')->with('success', 'Add Product Success');
    }

    public function edit(Item $item)
    {
        $categories = Category::get();
        return view('admin.item.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'foto' => 'required|image|mimes:jpg,png,jpeg',
        ]);

        $item->name = $request->name;
        $item->category_id = $request->category;
        $item->price = str_replace(".", "", $request->price);
        $item->description = $request->description;
        $item->quantity = $request->quantity;

        if($request->file('foto'))
        {
            if($item->foto !== "noimage.jpeg")
            {
                Storage::disk('public')->delete($item->foto);
            }
            $foto = $request->file('foto')->store('', 'public');
            $item->foto =$foto;
        }

        $item->update();

        return redirect()->route('admin.item')->with('success', 'Update Product Success');

    }

    public function destroy(Item $item)
    {
        if($item->foto !== "noimage.jpeg")
        {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        return redirect()->route('admin.item')->with('success', 'Delete Product Success');
    }
}
