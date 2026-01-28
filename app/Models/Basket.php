<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/** 
 * @Property int $order_id
 * @property string $name
 * @property int $product_id
 * @Property float $price
 * @Property float $price_with_discount
 * @Property int $quantity
*/ 

class Basket extends Model
{
    use HasFactory;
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
