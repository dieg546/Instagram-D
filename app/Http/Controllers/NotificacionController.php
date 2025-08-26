<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    //

    public function __construct()
    {
        
        $this->middleware('auth');

    }

    public function index(){

        $notificaciones = Notificacion::where('user_id',Auth::user()->id)->latest()->get();

        return view('notificaciones',[

            'notificaciones' => $notificaciones

        ]);

    }

    public function destroy(Notificacion $notificacion){

        $query = Notificacion::findOrFail($notificacion->id);

        $query->delete();

        return back();

    }

}
