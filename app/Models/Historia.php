<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historia extends Model
{
    //

    protected $fillable=[
        'user_id',
        'imagen',
    ];

    public function user(){

        return $this->belongsTo(User::class,'user_id');

    }

}
