<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutsideProduct extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
    ];

    public function outOrderes(){
        return $this->hasMany(OutOrder::class, 'outside_product_id', 'id');
    }
}
