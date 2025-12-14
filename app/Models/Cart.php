<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    protected $guarded = ['id'];
    protected $with = ['courses'];
    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }
    public function scopeSession()
    {
        return $this->where("session_id", session()->getId());
    }
    public function total()
    {
        return $this->courses()->sum('price');
    }
}
