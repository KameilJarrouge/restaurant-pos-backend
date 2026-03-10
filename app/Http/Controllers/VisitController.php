<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\InOrder;
use App\Models\OutOrder;
use App\Models\OutsideProduct;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use function Symfony\Component\Finder\in;

class VisitController extends Controller
{
    public function options()
    {
        $in = Product::query()->select(['id', 'name', 'sell_price', 'buy_price'])->get();
        $out = OutsideProduct::query()->select(['id', 'name', 'sell_price', 'buy_price'])->get();
        return response(['in' => $in, 'out' => $out]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Visit::query()->where('is_open', '1')->orderByDesc('created_at')->get());
    }

    public function search(Request $request)
    {
        if ($request->get('startDate') === $request->get('endDate')) {
            return response(Visit::query()->where('is_open', '0')
                ->whereDate('date', $request->get('startDate'))->orderByDesc('created_at')
                ->get());
        }
        return response(Visit::query()->where('is_open', '0')
            ->whereBetween('date', [$request->get('startDate'), $request->get('endDate')])->orderByDesc('created_at')
            ->get());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $setting = Setting::query()->first();
        Visit::query()->create([
            'name' => $request->get('name'),
            'people_count' => $request->get('people_count'),
            'table_count' => $request->get('table_count'),
            'underage_count' => $request->get('underage_count'),
            'entry_fee' => $setting->entry_fee,
            'underage_entry_fee' => $setting->underage_entry_fee,
            'table_fee' => $setting->table_fee,
            'date' => Carbon::now()
        ]);
        return response(['status' => 'ok', 'message' => "Table added"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Visit  $visit
     * @return \Illuminate\Http\Response
     */
    public function show(Visit $visit)
    {
        return response($visit->loadMissing(['outOrders', 'inOrders']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Visit  $visit
     * @return \Illuminate\Http\Response
     */
    public function edit(Visit $visit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Visit  $visit
     * @return \Illuminate\Http\Response
     */
    public function updateCount(Request $request, Visit $visit)
    {
        $visit->people_count = $request->get('people_count');
        $visit->underage_count = $request->get('underage_count');
        $visit->table_count = $request->get('table_count');
        $visit->save();
        return response(['status' => 'ok', 'message' => 'Table updated']);
    }

    public function closeVisit(Request $request, Visit $visit)
    {
        $visit->discount = $request->get('discount');
        $visit->is_open = false;
        $visit->date = Carbon::now();
        $visit->save();
        return response(['status' => 'ok', 'message' => 'Bill closed']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Visit  $visit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Visit $visit)
    {
        $visit->delete();
        return response(['status' => 'ok', 'message' => 'Table removed']);
    }

    public function statistics(Request $request)
    {
        $expenses = Expense::query()->whereBetween('date', [$request->get('startDate'), $request->get('endDate')])
            ->get(['id', 'buy_price', 'date']);
        $visitors = Visit::query()->where('is_open', 0)
            ->whereBetween('date', [$request->get('startDate'), $request->get('endDate')])
            ->get(['id', 'people_count', 'table_count', 'underage_count', 'underage_entry_fee', 'entry_fee', 'table_fee', 'discount', 'date']);
        return response(['visitors' => $visitors, 'expenses' => $expenses]);
    }
    public function ItemStatistics(Request $request)
    {
        //        $in = InOrder::query()->selectRaw('id,product_id,visit_id, (sell_price * count) as sell_total, (buy_price * count) as buy_total')
        //
        //            ->with(['visit'=> function($query) use($request){
        //                $query->select(['id','date'])->where('is_open', 0)->whereBetween('date',[$request->get('startDate'), $request->get('endDate')]);
        //            },'product'=>function ($query) use($request){
        //                $query->whereIn('id',$request->get('inProducts'));
        //            }])->get();
        //        $out = OutOrder::query()->selectRaw('id,outside_product_id,visit_id, (sell_price * count) as sell_total, (buy_price * count) as buy_total')
        //            ->with(['visit'=> function($query) use($request){
        //                $query->select(['id','date'])->where('is_open', 0)->whereBetween('date',[$request->get('startDate'), $request->get('endDate')]);
        //            },'outsideProduct'=>function ($query) use($request){
        //                $query->whereIn('id',$request->get('outProducts'));
        //            }])->get();
        $in = InOrder::query()->selectRaw('id,product_id,visit_id, (sell_price * count) as sell_total, (buy_price * count) as buy_total')
            ->withWhereHas('visit', function ($query) use ($request) {
                $query->select(['id', 'date'])->where('is_open', 0)->whereBetween('date', [$request->get('startDate'), $request->get('endDate')]);
            })->withWhereHas('product', function ($query) use ($request) {
                $query->select(['id', 'name'])->whereIn('id', $request->get('inProducts'));
            })->get();
        $out = OutOrder::query()->selectRaw('id,outside_product_id,visit_id, (sell_price * count) as sell_total, (buy_price * count) as buy_total')
            ->withWhereHas('visit', function ($query) use ($request) {
                $query->select(['id', 'date'])->where('is_open', 0)->whereBetween('date', [$request->get('startDate'), $request->get('endDate')]);
            })->withWhereHas('outsideProduct', function ($query) use ($request) {
                $query->whereIn('id', $request->get('outProducts'));
            })->get();
        return response(['in' => $in, 'out' => $out]);
    }
}
