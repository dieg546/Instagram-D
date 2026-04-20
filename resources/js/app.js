import Dropzone from "dropzone";

Dropzone.autoDiscover = false;

const dropzone = new Dropzone("#dropzone",{

    dictDefaultMessage: "Sube tu contenido aquí",
    acceptedFiles: ".png,.jpg,.jpeg,.gif",
    addRemoveLinks: true,
    dictRemoveFile: "Borrar Archivo",
    maxFiles: 1,
    uploadMultiple: false,

    init: function(){

        if(document.querySelector('[name="imagen"]').value.trim()){

            const imagenPublicada = {};
            imagenPublicada.size = 1234;
            imagenPublicada.name = document.querySelector('[name="imagen"]').value;

            this.options.addedfile.call(this,imagenPublicada);

            this.options.thumbnail.call(this,imagenPublicada,`/uploads/${imagenPublicada.name}`);

            imagenPublicada.previewElement.classList.add('dz-success','dz-complete');

        }

    }

});


dropzone.on('success',function(file, response){

    document.querySelector('[name="imagen"]').value = response.imagen;

});

dropzone.on('removedfile',function(){

    document.querySelector('[name="imagen"]').value ="";

});

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

console.log("HERE",dropzone)

import './echo';
