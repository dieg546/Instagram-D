<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowerController extends Controller
{
    //

    public function store(User $user,Request $request){

        $user->followers()->attach(Auth::user()->id);

        Notificacion::create([ 

            'user_id' => $user->id,
            'action_user' => Auth::user()->id,
            'mensaje' => "Empezó a seguirte."

        ]);

        $mainUser = Auth::user()->username;

        app(EmailController::class)->sendEmail($user->email,"Notificacion de seguimiento"
                ,"El usuario @{$mainUser} ha empezado a seguirte!");

        return back();

    }

    public function destroy(User $user,Request $request){

        $user->followers()->detach(Auth::user()->id);

        return back();

    }

}
