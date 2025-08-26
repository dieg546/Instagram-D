<?php

namespace App\Livewire;

use App\Models\Like;
use Livewire\Component;
use App\Models\Notificacion;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmailController;

class LikePost extends Component
{

    public $post;
    public $isLiked;
    public $count;

    public function mount($post){

        $this->isLiked = $post->checkLike(Auth::user());
        $this->count = $post->likes->count();

    }

    public function like(){

        if($this->post->checkLike(Auth::user())){

            $this->post->likes()->where('user_id',Auth::user()->id)->delete(); 
            $this->isLiked = false;
            $this->count--;
        }else{

            Like::create([

            'user_id' => Auth::user()->id,
            'post_id' => $this->post->id
 
            ]);

            Notificacion::create([ 

                'user_id' => $this->post->user->id,
                'action_user' => Auth::user()->id,
                'mensaje' => "Ha dado like a tu publicacion: {$this->post->titulo}"

            ]); 

            // app(EmailController::class)->sendEmail($this->post->user->email,"Like a tu Post"
            //     ,"El usuario @". Auth::user()->username ." ha dado like a tu post: ". $this->post->titulo);

            $this->isLiked = true;
            $this->count++;
        }

    }

    public function render()
    {
        return view('livewire.like-post');
    }
}
