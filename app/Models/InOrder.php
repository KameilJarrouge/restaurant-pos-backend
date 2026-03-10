<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InOrder extends Model
{
    use HasFactory;
    protected $with= ['product'];

    protected $guarded = [
        'id',
    ];

    public function product(){
        return $this->belongsTo(Product::class,'product_id','id');
    }

    public function visit(){
        return $this->belongsTo(Visit::class, 'visit_id','id');
    }

}
