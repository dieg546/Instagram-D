<div>
    
    <div class=" flex items-center gap-3">
        
        <input 
            wire:model.live="busqueda"
            type="text" 
            name="" 
            id=""
            placeholder="Buscar Usuario..."
            class=" bg-zinc-600 w-full p-4 rounded-md h-15"
        >      

        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
    </div>

    @if (sizeof($users) >0)
        
        <div class=" flex flex-col gap-5 mt-10 ">
        
            @foreach ($users as $user)

                <div class=" flex flex-col border rounded-2xl p-5">

                    <a href="{{route('posts.index',$user->username)}}"
                        class=" flex flex-row items-center gap-2"
                    >
                        <img src="{{$user->imagen ? asset('perfiles' . '/' . $user->imagen) 
                            : asset('img/usuario.svg')}}" 
                            alt="Imagen User"
                            height="50"
                            width="50"
                            class="rounded-full"
                        >
                        <span class=" text-2xl font-bold text-white">{{$user->username}}</span>
                    </a>

                </div>

                
            @endforeach  
        </div>
    @endif


</div>
