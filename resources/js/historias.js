let stories=document.querySelectorAll('.stories');
let CardStory = document.getElementById('card-id');
let imgContainerDiv = document.getElementById('show-card');
let imagenUsuarioHistoria = document.getElementById('user-history-img');
let nombreUsuarioHistoria = document.getElementById('nombre-usuario-history');

stories.forEach(story=>{

    story.addEventListener('click',(e)=>{

        CardStory.classList.remove("hidden");
        CardStory.classList.add("fixed","inset-0","flex","items-center","justify-center","bg-black/70");
        const contenidoJson = story.dataset.story;

        let contenido = JSON.parse(contenidoJson);        
        let url=`/historias/${contenido.imagen}`;
        
        imgContainerDiv.style.backgroundImage = `url('${url}')`;
        imgContainerDiv.classList.add('bg-cover','bg-center');

        let nombreUsuario = document.getElementById(`username-history${contenido.user_id}`).textContent;
        let imagenUsuario = document.getElementById(`img-user-history${contenido.user_id}`).src;

        imagenUsuarioHistoria.src = imagenUsuario;        
        nombreUsuarioHistoria.textContent = nombreUsuario;

        let FormHistory = document.getElementById('form-chath');
        let idUser = contenido.user_id;
        CardStory.appendChild(imgContainerDiv);
        
        FormHistory.action =  `/chat-historia/${idUser}`;

        setTimeout(()=>{
 
            CardStory.classList.add("hidden");
            CardStory.innerHTML="";

        },5000);

    });

});

CardStory.addEventListener('click',(e)=>{

    console.log("CLICK: "+e.target.id)
    if(e.target.id==='card-id'){
        CardStory.classList.add("hidden");
        imagenUsuarioHistoria.src="";
        nombreUsuarioHistoria.textContent="";
        CardStory.innerHTML="";
    }
    
    // imgContainerDiv.innerHTML="";

});

// stories.addEventListener("click",(e)=>{

    

// });

