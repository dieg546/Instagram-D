<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Models\Follower;
use App\Models\Notificacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    //

    public function __construct(){
        
        $this->middleware('auth');

    }

    public function busquedaChat(User $user){

        $idFollower = Auth::user()->followers->pluck('id')->toArray();

        $users = User::whereIn('id',$idFollower)->withCount(['unreadMessage'])->get();

        // dd($users);

        return view('busqueda-chat',[
            'users' => $users,
        ]);

    }

    public function chatUsuario(User $user){

        return view('user-chat',[
            'user' => $user,
        ]);

    }

    public function store(User $user,Request $request){

        Message::create([
            'sender_id' => Auth::user()->id,
            'receiver_id'=>$user->id,
            'message' => $request->mensaje,
            'file_name' => null, 
            'file_original_name' => null, 
            'folder_path' => null,
            'file_type' => null,
            'is_read' =>false,
        ]);

        Notificacion::create([ 

            'user_id' => $user->id,
            'action_user' => Auth::user()->id,
            'mensaje' => "Ha comentado tu historia."

        ]); 

        app(EmailController::class)->sendEmail($user->email,"Te han escrito un mensaje en tu historia",
                'El usuario @'. Auth::user()->username .' te ha escrito en tu historia.');

        return back();

    }

}
