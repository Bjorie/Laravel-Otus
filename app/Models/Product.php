<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/** 
* @property string $name
* @Property float $price
*/
class Product extends Model
{

    use HasFactory;
//
    protected $hidden = ['created_at','updated_at'];
    protected $fillable = [
            'name',
            'price'
    ];


}
