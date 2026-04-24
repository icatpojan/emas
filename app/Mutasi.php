<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    protected $guarded = [];
    protected $dates = ['date'];

    public function category()
    {
        return $this->belongsTo('App\Category', 'category_id', 'id');
    }
}
