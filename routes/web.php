<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BarraController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\HistoriaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Post\ImagenController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/crear-historia',[HistoriaController::class,'index'])->name('historia.index');
Route::post('/crear-historia',[HistoriaController::class,'store'])->name('historia.store');


Route::get('/send-mail',[EmailController::class,'sendEmail']);
Route::get('/buscar-usuario',[BarraController::class,'index'])->name('busqueda');

Route::get('/register',[RegisterController::class,'index'])->name('register');
Route::post('/register',[RegisterController::class,'store'])->name("register");

Route::get('/login',[LoginController::class,'index'])->name('login');
Route::post('/login',[LoginController::class,'store']);

Route::post('/logout',[LogoutController::class,'store'])->name('logout');

Route::get('/editar-perfil',[PerfilController::class,'index'])->name('perfil.index'); 
Route::post('/editar-perfil',[PerfilController::class,'store'])->name('perfil.store');

Route::get('/chat-busqueda/{user:username}',[ChatController::class,'busquedaChat'])->name('chat.busqueda');
Route::get('/chat-usuario/{user:username}',[ChatController::class,'chatUsuario'])->name('chat.usuario');

Route::get('/notificaciones',[NotificacionController::class,'index'])->name('notificacion.index');
Route::delete('/notificaciones/{notificacion:id}',[NotificacionController::class,'destroy'])->name('notificacion.destroy');

Route::get("/{user:username}",[PostController::class,"index"])->name("posts.index");
Route::get("/posts/create",[PostController::class,"create"])->name("posts.create");
Route::post('/posts',[PostController::class,'store'])->name('posts.store');
Route::get('/{user:username}/posts/{post}',[PostController::class,'show'])->name('posts.show');

Route::post('/{user:username}/posts/{post}',[ComentarioController::class,'store'])->name('comentarios.store');
Route::delete('/posts/{post}',[PostController::class,'destroy'])->name('posts.destroy');


Route::post("/imagen",[ImagenController::class,"store"])->name("imagenes.store");
Route::post("/imagen/historia",[ImagenController::class,"storeHistory"])->name("imagenesh.store");



//Siguiendo Usuarios


Route::post('/chat-historia/{user:id}',[ChatController::class,'store'])->name('chath-store');
Route::post('/{user:username}/follow',[FollowerController::class,'store'])->name('users.follow');
Route::delete('/{user:username}/unfollow',[FollowerController::class,'destroy'])->name('users.unfollow');


Route::post('/posts/{post}/likes',[LikeController::class,'store'])->name('like.store');
Route::delete('/posts/{post}/likes',[LikeController::class,'destroy'])->name('like.destroy');
