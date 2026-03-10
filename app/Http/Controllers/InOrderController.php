<?php

namespace App\Http\Controllers;

use App\Models\InOrder;
use App\Models\Product;
use App\Models\Visit;
use Illuminate\Http\Request;

class InOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Visit $visit)
    {
        $visit->inOrders()->create([
            'product_id' => $request->get('product_id'),
            'count' => $request->get('count'),
            'sell_price' => $request->get('sell_price'),
            'buy_price' => $request->get('buy_price')
        ]);
        // update count in warehouse
        $product = Product::query()->find($request->get('product_id'));
        $product->count -= $request->get('count');
        $product->save();
        return response(['status' => 'ok', 'message' => 'Order added']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InOrder  $inOrder
     * @return \Illuminate\Http\Response
     */
    public function show(InOrder $inOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InOrder  $inOrder
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InOrder $inOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InOrder  $inOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(InOrder $inOrder)
    {
        // restore count of removed order in warehouse
        $product = $inOrder->product;
        $product->count += $inOrder->count;
        $product->save();
        if($inOrder->delete()){
            return response(['status'=>'ok','message'=>'Order removed']);
        }
    }
}
