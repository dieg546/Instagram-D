<div>
    
    <div class=" w-full flex flex-col items-center justify-center ">

        <div class=" w-1/2 ">
            <div class="w-full bg-zinc-800 rounded-2xl p-5 h-120 flex flex-col justify-between">

                <div class=" overflow-y-auto h-[390px] p-5 no-scrollbar" id="chat-container">

                    @foreach ($messages as $message)
                        {{-- El que recibe mensaje--}}
                        {{-- {{dd($message)}} --}}
                        @if ($message->sender->id !== auth()->user()->id)
                        
                            <div class="grid pb-11">
                                <div class="flex gap-2.5 mb-4">
                                    {{-- {{$message->sender->imagen}} --}}
                                    <img src="{{$message->sender->imagen ? asset('perfiles' . '/' . $message->sender->imagen) 
                                    : asset('img/usuario.svg')}}" alt="Shanay image" class="w-10 h-11" class=" rounded-full">
                                    <div class="grid">
                                        <h5 class="text-white text-sm font-semibold leading-snug pb-1">{{$message->sender->name}}</h5>
                                        <div class="w-max grid">
                                            @if ($message->message)
                                                
                                                <div class="px-3.5 py-2 bg-gray-100 rounded justify-start  items-center gap-3 inline-flex">
                                                    <h5 class="text-gray-900 text-sm font-normal leading-snug">{{$message->message}}</h5>
                                                </div>

                                            @else
                                                
                                                <img src="{{asset('storage/'.$message->folder_path)}}" alt="imagen chat" height="100" width="100">     

                                            @endif

                                            <div class="justify-end items-center inline-flex mb-2.5">
                                                <h3 class="text-gray-300 text-xs font-normal leading-4 py-1">{{$message->created_at->setTimezone('America/Caracas')->format('h:i A')}}</h3>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- El que envia mensaje--}}

                            <div class="flex gap-2.5 justify-end pb-2">
                                <div class="">
                                    <div class="grid mb-2">
                                            <h5 class="text-right text-white text-sm font-semibold leading-snug pb-1">Tú</h5>
                                            @if ($message->message)
                                                <div class="px-3 py-2 bg-indigo-600 rounded">
                                                    <h2 class="text-white text-sm font-normal leading-snug">{{$message->message}}</h2>
                                                </div>    

                                            @else
                                                
                                               <img src="{{asset('storage/'.$message->folder_path)}}" alt="imagen chat" height="100" width="100">     

                                            @endif
                                            

                                            <div class="justify-start items-center inline-flex">
                                                <h3 class="text-gray-300 text-xs font-normal leading-4 py-1">{{$message->created_at->setTimezone('America/Caracas')->format('h:i A')}}</h3>
                                            </div>
                                    </div>
                                    
                                </div>
                                <img src="{{$message->sender->imagen ? asset('perfiles' . '/' . $message->sender->imagen) 
                                    : asset('img/usuario.svg')}}" alt="Perfil usuario auth" class="w-10 h-11">
                            </div>
                        @endif
                    @endforeach
                
                </div>

                {{-- form para el input --}}


                <form wire:submit='sendMessage' action="" id="id-message" method="POST" enctype="multipart/form-data">
                    <div class="w-full pl-3 pr-1 py-1 rounded-3xl border border-gray-200 items-center gap-2 inline-flex justify-between">
                        <div class="flex items-center gap-2 w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                <g id="User Circle">
                                <path id="icon" d="M6.05 17.6C6.05 15.3218 8.26619 13.475 11 13.475C13.7338 13.475 15.95 15.3218 15.95 17.6M13.475 8.525C13.475 9.89191 12.3669 11 11 11C9.6331 11 8.525 9.89191 8.525 8.525C8.525 7.1581 9.6331 6.05 11 6.05C12.3669 6.05 13.475 7.1581 13.475 8.525ZM19.25 11C19.25 15.5563 15.5563 19.25 11 19.25C6.44365 19.25 2.75 15.5563 2.75 11C2.75 6.44365 6.44365 2.75 11 2.75C15.5563 2.75 19.25 6.44365 19.25 11Z" stroke="#4F46E5" stroke-width="1.6" />
                                </g>
                            </svg>
                            <input wire:model='message' class=" w-full grow shrink basis-0 text-white text-xs font-bold text-md leading-4 focus:outline-none" placeholder="Escribe tu mensaje..." name="message">
                        </div>
                        <div class="flex items-center gap-2">
                            <label for="file-chat">
                                <input type="file" wire:model='file' name="file-chat" id="file-chat" class=" hidden" accept=".png,.jpeg,.jpg">
    
                                <svg class="cursor-pointer" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                    <g id="Attach 01">
                                        <g id="Vector">
                                            <path d="M14.9332 7.79175L8.77551 14.323C8.23854 14.8925 7.36794 14.8926 6.83097 14.323C6.294 13.7535 6.294 12.83 6.83097 12.2605L12.9887 5.72925M12.3423 6.41676L13.6387 5.04176C14.7126 3.90267 16.4538 3.90267 17.5277 5.04176C18.6017 6.18085 18.6017 8.02767 17.5277 9.16676L16.2314 10.5418M16.8778 9.85425L10.72 16.3855C9.10912 18.0941 6.49732 18.0941 4.88641 16.3855C3.27549 14.6769 3.27549 11.9066 4.88641 10.198L11.0441 3.66675" stroke="#9CA3AF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M14.9332 7.79175L8.77551 14.323C8.23854 14.8925 7.36794 14.8926 6.83097 14.323C6.294 13.7535 6.294 12.83 6.83097 12.2605L12.9887 5.72925M12.3423 6.41676L13.6387 5.04176C14.7126 3.90267 16.4538 3.90267 17.5277 5.04176C18.6017 6.18085 18.6017 8.02767 17.5277 9.16676L16.2314 10.5418M16.8778 9.85425L10.72 16.3855C9.10912 18.0941 6.49732 18.0941 4.88641 16.3855C3.27549 14.6769 3.27549 11.9066 4.88641 10.198L11.0441 3.66675" stroke="black" stroke-opacity="0.2" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M14.9332 7.79175L8.77551 14.323C8.23854 14.8925 7.36794 14.8926 6.83097 14.323C6.294 13.7535 6.294 12.83 6.83097 12.2605L12.9887 5.72925M12.3423 6.41676L13.6387 5.04176C14.7126 3.90267 16.4538 3.90267 17.5277 5.04176C18.6017 6.18085 18.6017 8.02767 17.5277 9.16676L16.2314 10.5418M16.8778 9.85425L10.72 16.3855C9.10912 18.0941 6.49732 18.0941 4.88641 16.3855C3.27549 14.6769 3.27549 11.9066 4.88641 10.198L11.0441 3.66675" stroke="black" stroke-opacity="0.2" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                        </g>
                                    </g>
                                </svg>

                            </label>
                            <button type="submit" class="items-center flex px-3 py-2 bg-indigo-600 rounded-full shadow cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <g id="Send 01">
                                        <path id="icon" d="M9.04071 6.959L6.54227 9.45744M6.89902 10.0724L7.03391 10.3054C8.31034 12.5102 8.94855 13.6125 9.80584 13.5252C10.6631 13.4379 11.0659 12.2295 11.8715 9.81261L13.0272 6.34566C13.7631 4.13794 14.1311 3.03408 13.5484 2.45139C12.9657 1.8687 11.8618 2.23666 9.65409 2.97257L6.18714 4.12822C3.77029 4.93383 2.56187 5.33664 2.47454 6.19392C2.38721 7.0512 3.48957 7.68941 5.69431 8.96584L5.92731 9.10074C6.23326 9.27786 6.38623 9.36643 6.50978 9.48998C6.63333 9.61352 6.72189 9.7665 6.89902 10.0724Z" stroke="white" stroke-width="1.6" stroke-linecap="round" />
                                    </g>
                                </svg>
                                <h3 class="text-white text-xs font-semibold leading-4 px-2">Enviar</h3>
                            </button>
                        </div>

                        @if ($file)
                            
                            <img src="{{$file->temporaryUrl()}}" alt="imagen temporal" height="80" width="80" class=" object-cover rounded-lg">

                            <button wire:click="$set('file',null)" type="button" class=" text-red-500 ms-2 text-xl cursor-pointer" >
                                X
                            </button>

                        @endif

                    </div>
                </form>
                
            </div>
        </div>

    </div>

</div>


<script type="module">

    let ChatContainer = document.getElementById('chat-container');

    Livewire.on('messages-updated',()=>{

        setTimeout(()=>{
            ultimoMensaje();
        },50);
        
    });

    window.onload = ()=>{

        ultimoMensaje();

    }

    function ultimoMensaje(){

        ChatContainer.scrollTop = ChatContainer.scrollHeight;

    }

</script>