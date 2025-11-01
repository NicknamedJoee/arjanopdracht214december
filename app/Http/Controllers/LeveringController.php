<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeveringController extends Controller
{
    public function show(Product $product)
    {
        $leveringen = collect(DB::select('CALL sp_GetLeveringenForProduct(?)', [ $product->Id ]));

        // US01 Scenario_02: no voorraad in magazijn -> message + 4s redirect
        $mag = collect(DB::select('CALL sp_GetMagazijnForProduct(?)', [ $product->Id ]))->first();
        if (!$mag or ($mag->AantalAanwezig === null or $mag->AantalAanwezig <= 0)) {
            $verwachtRow = collect(DB::select('CALL sp_GetMaxNextLeveringDate(?)', [ $product->Id ]))->first();
            return response()->view('leveringen.empty', [
                'product' => $product,
                'verwacht' => $verwachtRow?->MaxNextDate
            ]);
        }

        // header row uses last levering's leverancier details from the join payload
        $header = $leveringen->last();

        return view('leveringen.show', compact('product','leveringen','header'));
    }
}