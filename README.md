# Gestión deportiva: interfaz web

Aplicación Laravel para administrar equipos, jugadores y goles. Consume la API del repositorio `Backend_Examen1.test`.

## Requisitos

- PHP 8.1 o superior y Composer
- Node.js y npm
- Backend ejecutándose en `http://127.0.0.1:8002`

## Instalación

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
npm run build
```

Configura la URL de la API en `.env`:

```env
API_URL=http://127.0.0.1:8002/api
```

## Ejecución local

Inicia el backend en una terminal:

```powershell
Set-Location C:\xampp\htdocs\Backend_Examen1.test
php artisan serve --host=127.0.0.1 --port=8002
```

Inicia la interfaz en otra terminal:

```powershell
Set-Location C:\xampp\htdocs\ExamenFinal_Ap
php artisan serve --host=127.0.0.1 --port=8010
```

Abre `http://127.0.0.1:8010`. Los equipos, jugadores y goles que ves se consultan desde la base de datos del backend.

## Funcionalidad

- Crear, editar y eliminar equipos, jugadores y goles.
- Subir fotos JPG, PNG o WebP de hasta 5 MB; previsualizarlas, reemplazarlas y quitarlas.
- Las fotos se guardan en Cloudinary mediante el backend.
