<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class BarraBusqueda extends Component
{

    public $busqueda = "";

    public function render()
    {

        $users=[];

        if(strlen($this->busqueda)>0){
            $users = User::where('username','like','%' . $this->busqueda . '%')->get();
        }
        

        return view('livewire.barra-busqueda',[

            'users' => $users,

        ]);
    }
}
