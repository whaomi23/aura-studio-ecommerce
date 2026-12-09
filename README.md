# Aura | Studio ! Ecommerce

Aplicación web de comercio electrónico para una boutique de moda. Incluye una página de inicio, catálogo con búsqueda y filtros, detalle y administración de artículos, carrito de compras por sesión, registro e inicio de sesión.

## Capturas

Las imágenes originales están en [`public/readme`](public/readme/).

### Página de inicio

![Página de inicio de AURA / STUDIO](public/readme/Screenshot%202026-12-09%20at%2013-13-30%20AURA%20_%20STUDIO.png)

### Catálogo y filtros

![Catálogo de productos](public/readme/Screenshot%202026-12-09%20at%2013-14-01%20AURA%20_%20STUDIO%20%C2%B7%20Colecci%C3%B3n.png)

### Carrito de compras

![Carrito de compras](public/readme/Screenshot%202026-12-09%20at%2013-14-55%20AURA%20_%20STUDIO%20%C2%B7%20Colecci%C3%B3n.png)

### Detalle de producto

![Detalle de producto](public/readme/Screenshot%202026-12-09%20at%2013-15-38%20Blusa%20drapeada%20esencial.png)

### Imagen de marca

![Imagen de marca AURA / STUDIO](public/readme/image.png)

## Tecnologías

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Laravel-Blade-FF2D20?logo=laravel&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Markup-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Styles-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript&logoColor=black)
![Node.js](https://img.shields.io/badge/Node.js-Tooling-5FA04E?logo=nodedotjs&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?logo=vite&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependencies-885630?logo=composer&logoColor=white)

- **PHP 8.1 o superior** y **Laravel 10** para la aplicación y las rutas web.
- **MySQL** como base de datos configurada en `.env.example`; Laravel permite configurar otro motor compatible.
- **Blade** para las vistas del servidor y **Eloquent ORM** para el acceso a datos.
- **HTML, CSS y JavaScript** para la interfaz. Los estilos principales están en `public/css/app.css`.
- **Node.js, npm y Vite 5** para compilar los recursos configurados en `resources/`.
- **Composer** para las dependencias PHP.

## Arquitectura

La aplicación sigue la estructura MVC de Laravel:

```text
app/
├── Http/Controllers/ArticuloController.php  # Operaciones CRUD de artículos
└── Models/
    ├── Articulo.php                         # Modelo Eloquent de artículos
    └── User.php                             # Modelo de usuarios

database/
├── migrations/                              # Esquema y cambios de la base de datos
└── seeders/                                  # Datos de ejemplo para la tienda

resources/views/
├── welcome.blade.php                         # Inicio
├── tienda.blade.php                          # Catálogo
├── carrito.blade.php                         # Carrito
├── articulos/                                # Vistas de administración y detalle
├── auth/                                     # Inicio de sesión y registro
└── layouts/                                  # Plantillas compartidas

routes/
└── web.php                                   # Rutas, filtros, carrito y autenticación

public/
├── css/                                      # Hojas de estilo servidas directamente
├── images/                                   # Imágenes WebP de la tienda
└── readme/                                   # Capturas incluidas en este documento
```

Las rutas reciben las solicitudes y devuelven vistas Blade; `ArticuloController` gestiona el alta, consulta, edición y eliminación de artículos mediante Eloquent. El catálogo filtra por texto, categoría, color y talla, y permite ordenar por nombre o precio. El carrito se guarda en la sesión del usuario, no en una tabla de pedidos.

## Base de datos

Las migraciones se encuentran en `database/migrations`. La conexión local se define mediante las variables `DB_*` del archivo `.env`.

| Tabla | Propósito |
| --- | --- |
| `articulos` | Catálogo de prendas. Contiene `id`, `nombre`, `slug` (único), `color`, `talla`, `categoria`, `imagen`, `precio`, `stock` y marcas de tiempo. |
| `users` | Cuentas de usuario para registro e inicio de sesión. |
| `password_reset_tokens` | Tokens para recuperación de contraseña. |
| `failed_jobs` | Registro de trabajos en cola que hayan fallado. |
| `personal_access_tokens` | Tokens de acceso administrados por Laravel Sanctum. |

Las migraciones crean inicialmente `articulos` y después agregan `precio` y `stock`. La ruta de checkout actual valida los datos y vacía el carrito; no registra pedidos ni procesa pagos.

Para cargar los productos de demostración se puede ejecutar el seeder incluido:

```bash
php artisan db:seed --class=StoreProductsSeeder
```

## Instalación local

Requisitos: PHP 8.1+, Composer, Node.js/npm y un servidor de base de datos (MySQL por defecto).

1. Clona el repositorio e instala las dependencias:

   ```bash
   git clone https://github.com/whaomi23/aura-studio-ecommerce.git
   cd aura-studio-ecommerce
   composer install
   npm install
   ```

2. Prepara la configuración y genera la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows puedes copiar `.env.example` como `.env` desde el Explorador de archivos o con `Copy-Item .env.example .env` en PowerShell. Configura `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` para tu base de datos.

3. Crea el esquema, carga los productos de ejemplo y prepara el acceso a imágenes subidas:

   ```bash
   php artisan migrate
   php artisan db:seed --class=StoreProductsSeeder
   php artisan storage:link
   ```

4. Compila los recursos y arranca el servidor local:

   ```bash
   npm run build
   php artisan serve
   ```

   Abre la dirección local indicada por Artisan, normalmente `http://127.0.0.1:8000`.

## Pruebas

```bash
php artisan test
```
