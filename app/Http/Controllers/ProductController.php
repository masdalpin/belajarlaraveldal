<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supploer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'images' => 'required|mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required|numeric|min:0|max:1000',
            'unit' => 'required|max:4',
            'price' => 'required',
        ]);

        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.' .
            $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);

        $product = Product::create([
            'name' => $request->name,
            'images' => $filename, // hgjgjhghjgjh.[jpg]
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description
        ]);

        return redirect()->route('products.show', $product->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'images' => 'mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required|numeric|min:0|max:1000',
            'unit' => 'required|max:4',
            'price' => 'required',
        ]);

        $product = Product::find($id);
        $filename = $product->images;

        if ($request->hasFile('images')) {
            $images = $request->file('images');
            $directory = 'images/';
            $filename = Str::random(10) . '.' .
                $images->getClientOriginalExtension();
            Storage::putFileAs($directory, $images, $filename);
        }

        $product->update([
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description
        ]);

        return redirect()->route('products.show', $product->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
