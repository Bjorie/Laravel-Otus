<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Basket extends Model
{
    use HasFactory, SoftDeletes;
    //
    protected $hidden = ['created_at','updated_at'];
    protected $fillable = [
            'order_id',
            'name',
            'product_id',
            'price',
            'price_with_discount',
            'quantity'
    ];



}
