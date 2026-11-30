# Ruta Motor

Frontend visual del sistema de gestion de concesionario. Las pantallas consumen la API del proyecto Backend_Examen y permiten administrar clientes, coches, revisiones y consultas.

## Requisitos

- PHP 8.1 o superior
- Composer
- Node.js y npm
- Backend_Examen ejecutandose en `http://127.0.0.1:8000`

## Instalacion

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
npm run build
```

Configura en `.env` la direccion del backend:

```env
API_URL=http://127.0.0.1:8000/api
```

## Ejecucion

Inicia el backend:

```powershell
cd C:\xampp\htdocs\Backend_Examen
php artisan serve --host=127.0.0.1 --port=8000
```

Inicia el frontend:

```powershell
cd C:\xampp\htdocs\frontend_examen
php artisan serve --host=127.0.0.1 --port=8001
```

Abre `http://127.0.0.1:8001`.
