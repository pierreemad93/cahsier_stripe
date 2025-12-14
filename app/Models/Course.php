<?php

namespace App\Models;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    //
    protected $guarded = ['id'];
    public function carts()
    {
        return $this->belongsToMany(Cart::class);
    }
}
