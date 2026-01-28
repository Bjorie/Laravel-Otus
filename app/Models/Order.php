<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/** 
 * @Property int $user_id
 * @Property float $total_amount
 * @property string $delivery_address
 * @property string $comment_order
 */ 
class Order extends Model
{
    //

    use HasFactory;


    protected $hidden = ['created_at','updated_at'];
    protected $fillable = [
            'user_id',
            'total_amount',
            'delivery_address',
            'comment_order'
    ];

}
