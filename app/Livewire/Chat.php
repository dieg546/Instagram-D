<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Events\MessageEvent;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmailController;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Chat extends Component
{

    use WithFileUploads;

    public $user;
    public $message;
    public $messages;
    public $senderId;
    public $receiverId;
    public $file;

    public function mount($userId){

        $this->user = $this->getUser($userId);

        $this->senderId = Auth::user()->id;
        $this->receiverId = $userId;

        $this->messages = $this->getMessage();

    }

    public function render()
    {
        return view('livewire.chat');
    }

    public function getUser($userId){

        return User::find($userId);

    } 

    public function getMessage(){

        return Message::with('sender:id,name,imagen','receiver:id,name,imagen')
        ->where(function($query){
            $query->where('sender_id',Auth::user()->id)
            ->where('receiver_id',$this->user->id);
        })->orWhere(function($query){
            $query->where('sender_id',$this->user->id)
            ->where('receiver_id',Auth::user()->id);
        })->get();

    }

    public function sendMessage(){

        // dd($this->file); 

        $sentMessage=$this->saveMessage()->load('sender:id,name,imagen','receiver:id,name,imagen');

        $this->messages[] = $sentMessage;
        // dd($sentMessage);
        broadcast(new MessageEvent($sentMessage));

        $this->message = null;
        $this->file = null;


        $this->dispatch('messages-updated');

    }

    #[On('echo-private:chat-channel.{senderId},MessageEvent')]
    public function listenMessage($event){

        $newMessage = Message::find($event['message']['id'])->load('sender:id,name,imagen','receiver:id,name,imagen');
        $this->messages[]=$newMessage;

        // dd($this->messages);
    }

    public function saveMessage(){

        // dd($this->file);

        $fileName = null; 
        $fileOriginalName = null;
        $folderPath = null;
        $fileType = null;

        if($this->file){
            $fileName = $this->file->hashName(); 
            $fileOriginalName = $this->file->getClientOriginalName();
            $folderPath =$this->file->store('chat_files','public');
            $fileType = $this->file->getMimeType();
        }
        

        // dd($folderPath);
        // $user = $this->getUser()

        // app(EmailController::class)->sendEmail($this->user->email,"Te han enviado un mensaje.",
        //         Auth::user()->username . ': ' . $this->message);

        return Message::create([
            'sender_id' => Auth::user()->id,
            'receiver_id'=>$this->user->id,
            'message' => $this->message,
            'file_name' => $fileName, 
            'file_original_name' => $fileOriginalName, 
            'folder_path' => $folderPath,
            'file_type' => $fileType,
            'is_read' =>false,
        ]);
    }

}
