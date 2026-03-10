<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutOrder extends Model
{
    use HasFactory;
    protected $with= ['outsideProduct'];

    protected $guarded = [
        'id',
    ];

    public function outsideProduct(){
        return $this->belongsTo(OutsideProduct::class, 'outside_product_id','id');
    }

    public function visit(){
        return $this->belongsTo(Visit::class,'visit_id','id');
    }
}
