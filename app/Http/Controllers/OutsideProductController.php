<?php

namespace App\Http\Controllers;

use App\Models\OutsideProduct;
use Illuminate\Http\Request;

class OutsideProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(OutsideProduct::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        OutsideProduct::query()->create([
            'name' => $request->get('name'),
            'buy_price'=> $request->get('buy_price'),
            'sell_price' => $request->get('sell_price'),
        ]);
        return response(['status'=> 'ok','message'=> 'New item added']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\OutsideProduct  $outsideProduct
     * @return \Illuminate\Http\Response
     */
    public function show(OutsideProduct $outsideProduct)
    {
        return response($outsideProduct);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\OutsideProduct  $outsideProduct
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OutsideProduct $outsideProduct)
    {
        $outsideProduct->update([
            'name' => $request->get('name'),
            'buy_price'=> $request->get('buy_price'),
            'sell_price' => $request->get('sell_price'),
        ]);
        return response(['status'=> 'ok','message'=> 'Item updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\OutsideProduct  $outsideProduct
     * @return \Illuminate\Http\Response
     */
    public function destroy(OutsideProduct $outsideProduct)
    {
        $outsideProduct->delete();
        return response(['status'=> 'ok','message'=> 'Item removed']);

    }
}
