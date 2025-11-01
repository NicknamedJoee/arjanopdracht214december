<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MagazijnController extends Controller
{
    public function index()
    {
        $producten = Product::with('magazijn')
            ->orderBy('Barcode', 'asc')
            ->get();

        return view('magazijn.index', compact('producten'));
    }
}