# Red de Librerías

Proyecto de práctica en Laravel 10: el sitio público de una red de tres librerías y un sistema con login para administrar sus libros.

![Sistema de libros](capturas/libros.png)

## Qué hace

- Sitio público con inicio, nosotros, catálogo y contacto, adaptado a celular, tablet y computador
- Registro e inicio de sesión
- Agregar, editar y eliminar libros con modales y Ajax
- Filtros por título, librería y fecha de ingreso
- Validación en el navegador y en el servidor, con mensajes en español
- Al eliminar, el libro se desactiva en vez de borrarse, así se conserva el registro

## Tecnologías

- PHP 8.2 y Laravel 10
- MySQL (MariaDB de XAMPP)
- Blade y laravel/ui
- Bootstrap 5.3, jQuery 3.7 y Font Awesome 6

## Base de datos

| Tabla | Campos principales |
| --- | --- |
| `librerias` | `nombre`, `direccion` |
| `libros` | `titulo`, `autor`, `precio`, `estado`, `id_libreria` |

Cada libro pertenece a una librería.

## Cómo correrlo

Necesitas PHP 8.2, Composer y MySQL.

1. Clona el repositorio y entra a la carpeta:

   ```bash
   git clone https://github.com/Faraysito/librerias.git
   cd librerias
   ```

2. Enciende MySQL y crea una base de datos vacía llamada `librerias`.

3. Instala y configura el proyecto:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

   El `.env` de ejemplo usa el usuario `root` sin contraseña, como viene en XAMPP. Si el tuyo es distinto, cámbialo ahí.

4. Importa `database/datos_prueba.sql` desde phpMyAdmin para cargar las librerías y los libros de ejemplo.

5. Levanta el servidor y entra a http://127.0.0.1:8000:

   ```bash
   php artisan serve
   ```

Para administrar los libros, crea una cuenta desde el menú.

## Dónde está cada cosa

- `routes/web.php`: rutas
- `app/Http/Controllers/LibroController.php`: catálogo, filtros y CRUD
- `resources/views/libros.blade.php`: tabla, modales y Ajax
- `database/migrations`: estructura de las tablas

## Nota

Está pensado para uso local. Laravel 10 ya no recibe parches de seguridad, así que no conviene publicarlo en internet sin actualizarlo.

Hecho por Diego Farias.
