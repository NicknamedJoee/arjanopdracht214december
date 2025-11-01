<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('Naam')->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Naam' => ['required','string','max:250'],
            'Barcode' => ['required','string','max:250'],
            'IsActief' => ['nullable'],
            'Opmerking' => ['nullable','string','max:250'],
        ]);

        $isActief = $request->boolean('IsActief') ? 1 : 0;

        DB::statement('CALL sp_CreateProduct(?, ?, ?, ?)', [
            $data['Naam'],
            $data['Barcode'],
            $isActief,
            $data['Opmerking'] ?? null
        ]);

        return redirect()->route('products.index')->with('ok','Product aangemaakt.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'Naam' => ['required','string','max:250'],
            'Barcode' => ['required','string','max:250'],
            'IsActief' => ['nullable'],
            'Opmerking' => ['nullable','string','max:250'],
        ]);

        $isActief = $request->boolean('IsActief') ? 1 : 0;

        DB::statement('CALL sp_UpdateProduct(?, ?, ?, ?, ?)', [
            $product->Id,
            $data['Naam'],
            $data['Barcode'],
            $isActief,
            $data['Opmerking'] ?? null
        ]);

        return redirect()->route('products.index')->with('ok','Product bijgewerkt.');
    }

    public function destroy(Product $product)
    {
        DB::statement('CALL sp_DeleteProduct(?)', [ $product->Id ]);
        return redirect()->route('products.index')->with('ok','Product verwijderd.');
    }
}