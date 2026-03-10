<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Product::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Product::query()->create([
            'name' => $request->get('name'),
            'count'=> $request->get('count'),
            'buy_price'=> $request->get('buy_price'),
            'sell_price' => $request->get('sell_price'),
        ]);
        return response(['status'=> 'ok','message'=> 'New item added']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        return response($product);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $product->update([
            'name' => $request->get('name'),
            'count'=> $request->get('count'),
            'buy_price'=> $request->get('buy_price'),
            'sell_price' => $request->get('sell_price'),
        ]);
        return response(['status'=> 'ok','message'=> 'Item updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response(['status'=> 'ok','message'=> 'Item removed']);

    }
}
