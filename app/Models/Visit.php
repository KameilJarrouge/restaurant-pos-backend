<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $appends = ['total', 'statistics'];

    public function getTotalAttribute()
    {
        $inTotal = $this->inOrders()->selectRaw('sum(count * sell_price) as sum')->first();
        $outTotal = $this->outOrders()->selectRaw('sum(count * sell_price) as sum')->first();
        $total = $inTotal->sum + $outTotal->sum + ($this->people_count * $this->entry_fee) + ($this->table_count * $this->table_fee) + ($this->underage_count * $this->underage_entry_fee);
        return $total;
    }

    public function getStatisticsAttribute()
    {
        $inTotal = $this->inOrders()->selectRaw('sum(count * sell_price) as sell_sum, sum(count * buy_price) as buy_sum')->first();
        $outTotal = $this->outOrders()->selectRaw('sum(count * sell_price) as sell_sum, sum(count * buy_price) as buy_sum')->first();
        $visit =  ($this->people_count * $this->entry_fee) + ($this->table_count * $this->table_fee) + ($this->underage_count * $this->underage_entry_fee) - $this->discount;
        $pure = ($inTotal->sell_sum + $outTotal->sell_sum)  -   ($inTotal->buy_sum + $outTotal->buy_sum);
        //        return [$inTotal,$outTotal,$pure, $visit];
        $filthy = $inTotal->sell_sum + $outTotal->sell_sum;
        return ['pure_gain' => $pure + $visit, 'total_gain' => $filthy + $visit];
    }


    protected $guarded = [
        'id'
    ];

    public function outOrders()
    {
        return $this->hasMany(OutOrder::class, 'visit_id', 'id');
    }

    public function products()
    {
        return $this->hasManyThrough(Product::class, InOrder::class, 'visit_id', 'id', 'id', 'product_id');
    }
    public function inOrders()
    {
        return $this->hasMany(InOrder::class, 'visit_id', 'id');
    }

    public function outProducts()
    {
        return $this->hasMany(InOrder::class, 'visit_id', 'id')->selectRaw('sum(count * sell_price) as total');
    }
}
