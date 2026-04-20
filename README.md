#  Instagram Clon - Guía de Instalación

Este proyecto es un clon funcional de Instagram desarrollado con **Laravel**, **Inertia.js**, **Vue.js** y **Tailwind CSS**. Incluye funcionalidades de tiempo real con **Laravel Reverb**, subida de imágenes con **Dropzone** y gestión de correos electrónicos.

##  Requisitos Previos

Asegúrate de tener instalado:
* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL

---

## Pasos de Instalación

### 1. Clonar el repositorio
```bash
git clone <url-del-repositorio>
cd <nombre-del-proyecto>

composer install
npm install

cp .env.example .env #Copiamos el archivo .env
php artisan key:generate #Generamos el api key de la app

```

## Configuracion de la Base de Datos
En el archivo .env
```

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tu_base_de_datos
DB_USERNAME=root
DB_PASSWORD=tu_password

```

## Configuracion de Reverb para la mensajeria 
En el archivo .env
```

BROADCAST_CONNECTION=reverb

REVERB_APP_ID=850421
REVERB_APP_KEY=un5wxpg5ggez2fek3bkd
REVERB_APP_SECRET=4emm6ljkqwutk5fxql3h
REVERB_HOST="127.0.0.1"
REVERB_PORT=8008
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

```

## Configurar Correo Mailtrap

En el archivo .env

```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
```

## Correr migraciones

En la consola del proyecto

```

php artisan migrate

```

## Correr el Proyecto

```
php artisan serve
npm run dev
php artisan reverb:start
```
