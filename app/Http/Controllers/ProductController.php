<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'size'   => 'required|string',
            'price'  => 'required|numeric|min:0',
            'unit'   => 'required|string|max:20',
            'ammount'=> 'required|numeric|min:0',
            'notes'  => 'nullable|string',
        ]);

        Product::create([
            'name'    => $request->name,
            'size'    => $request->size,
            'price'   => $request->price,
            'unit'    => $request->unit,
            'ammount' => $request->ammount,
            'notes'   => $request->notes,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'size'   => 'required|string',
            'price'  => 'required|numeric|min:0',
            'unit'   => 'required|string|max:20',
            'ammount'=> 'required|numeric|min:0',
            'notes'  => 'nullable|string',
        ]);

        $product->update([
            'name'    => $request->name,
            'size'    => $request->size,
            'price'   => $request->price,
            'unit'    => $request->unit,
            'ammount' => $request->ammount,
            'notes'   => $request->notes,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }

    public function generatePDF($id)
    {
        $product = Product::findOrFail($id);
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('products.pdf', compact('product'));
        return $pdf->stream('product' . $product->id . '.pdf');
    }

    
}