<?php

namespace App\Http\Controllers;

use App\Mail\EnvioEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    //

    public function sendEmail($correo,$asunto,$contenido){

        // $toEmail = $correo;
        // $message = $mensaje;
        // $subject = $asunto;

        Mail::raw($contenido,function($message) use ($asunto,$correo){
            $message->to($correo)->subject($asunto);
        });

        // Mail::to($toEmail)->send(new EnvioEmails($message,$subject));

    }

}
