<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    //

    protected $fillable=[
        'user_id',
        'action_user',
        'mensaje',
    ];

    public function autor(){

        return $this->belongsTo(User::class,'action_user');

    }

}
