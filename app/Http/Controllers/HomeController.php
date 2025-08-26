<?php

namespace App\Http\Controllers;

use App\Models\Follower;
use App\Models\Historia;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    } 


    public function index(){

        $idsContainer = Auth::user()->followings->pluck('id')->toArray();
    
        $posts = Post::whereIn('user_id',$idsContainer)->latest()->get();

        // dd(Auth::user()->followings);
        // $usersFollowing = User::whereIn('id',$idsContainer)->get();
        $usersFollowing = Historia::whereIn('user_id',$idsContainer)->get();
        // dd($idsContainer);
        // dd($usersFollowing->user->username);
        $users = User::whereNotIn('id',$idsContainer)->inRandomOrder()->limit(3)->get();

        return view('home',[
            'posts' => $posts, 
            'users' => $users,
            'following' => $usersFollowing
        ]);

    }

}
