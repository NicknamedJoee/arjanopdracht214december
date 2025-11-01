<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AllergenenController extends Controller
{
    public function show(Product $product)
    {
        $rows = collect(DB::select('CALL sp_GetAllergenenForProduct(?)', [ $product->Id ]));

        // US02 Scenario_02: no allergenen -> message + 4s redirect
        if ($rows->isEmpty()) {
            return response()->view('allergenen.empty', ['product' => $product]);
        }

        return view('allergenen.show', [
            'product' => $product,
            'rows' => $rows
        ]);
    }
}