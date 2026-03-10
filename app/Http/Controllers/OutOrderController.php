<?php

namespace App\Http\Controllers;

use App\Models\OutOrder;
use App\Models\OutsideProduct;
use App\Models\Visit;
use Illuminate\Http\Request;

class OutOrderController extends Controller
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
    public function store(Request $request,Visit $visit)
    {
        $visit->outOrders()->create([
            'outside_product_id' => $request->get('product_id'),
            'count' => $request->get('count'),
            'sell_price' => $request->get('sell_price'),
            'buy_price' => $request->get('buy_price')
        ]);
        

        return response(['status' => 'ok', 'message' => 'Order added']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\OutOrder  $outOrder
     * @return \Illuminate\Http\Response
     */
    public function show(OutOrder $outOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\OutOrder  $outOrder
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OutOrder $outOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\OutOrder  $outOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(OutOrder $outOrder)
    {
        if($outOrder->delete()){
            return response(['status'=>'ok','message'=>'Order removed']);
        }
    }
}
