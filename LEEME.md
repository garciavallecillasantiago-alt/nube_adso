# NUBE-ADSO: archivos del taller

1. Crear el proyecto (con internet):
   composer create-project laravel/laravel nube-adso "^12.0"
2. Copiar el contenido de esta carpeta sobre `nube-adso/` (reemplaza routes/web.php).
3. En `config/database.php`, conexión `pgsql`, verificar la línea:
   'sslmode' => env('DB_SSLMODE', 'prefer'),
4. Local (XAMPP/MariaDB): `php artisan migrate` y `php artisan serve`.
5. Neon: crear proyecto `nube_adso_db`, copiar credenciales. Render: Web Service > Docker,
   cargar variables de `.env.render.example`, plan Free.
6. `git init`, subir a GitHub (el .env NO se sube) y conectar el repo en Render.
