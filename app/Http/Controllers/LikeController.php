<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    //

    public function store(Post $post){

        // dd($post->checkLike(Auth::user()));

        Like::create([

            'user_id' => Auth::user()->id,
            'post_id' => $post->id

        ]);         

        return back();
    }

    public function destroy(Post $post,Request $request){

        $request->user()->likes()->where('post_id',$post->id)->delete(); 

        return back();
    }

}
