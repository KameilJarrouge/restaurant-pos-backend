<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        if($request->get('startDate') === $request->get('endDate')){
            return response(Expense::query()
                ->whereDate('date',$request->get('startDate'))->orderBy('created_at')
                ->get());
        }
        return response(Expense::query()
            ->whereBetween('date',[$request->get('startDate'),$request->get('endDate')])->orderBy('created_at')
            ->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Expense::query()->create([
            'name' => $request->get('name'),
            'buy_price'=> $request->get('buy_price'),
            'date' => $request->get('date'),
        ]);
        return response(['status'=> 'ok','message'=> 'Expense added']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function show(Expense $expense)
    {
        return response($expense);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Expense $expense)
    {
        $expense->update([
            'name' => $request->get('name'),
            'buy_price'=> $request->get('buy_price'),
            'date' => $request->get('date'),
        ]);
        return response(['status'=> 'ok','message'=> 'Expense updated']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();
        return response(['status'=> 'ok','message'=> 'Expense removed']);

    }
}
