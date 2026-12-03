# III-UNIDAD-ISC305

API REST de personas para la tercera unidad de ISC-305 Programación Web. La aplicación Laravel 13 se encuentra en `backend/` y la colección de solicitudes está en `postman/`. Las rutas de personas requieren autenticación mediante tokens de Laravel Sanctum.

## Requisitos

- PHP 8.3 o superior con las extensiones de Laravel y `pdo_mysql`.
- Composer 2, Git, MySQL activo y Postman.

## Configuración y ejecución

En MySQL, cree la base de datos y use una cuenta local con permisos sobre ella.

```sql
CREATE DATABASE IF NOT EXISTS isc305_unidad3
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Desde la raíz del repositorio, ejecute en PowerShell:

```powershell
cd backend
composer install
Copy-Item .env.example .env
```

Cree `.env` únicamente en una instalación nueva. Ajuste `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` con los datos de su MySQL. La plantilla contiene el nombre de la base de datos y valores de ejemplo. Mantenga `.env` fuera de Git.

```powershell
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed --class=UsuarioApiSeeder
php artisan route:list --path=api
php artisan serve
```

Ejecute `key:generate` al configurar una instalación nueva. Mantenga la terminal del servidor abierta mientras realiza las solicitudes.

## Endpoints

Envíe `Accept: application/json` en cada solicitud y `Content-Type: application/json` en POST y PUT.

Para la práctica, el seeder crea o actualiza el usuario `admin` con contraseña `12345678`. Envíe estas credenciales como JSON a `POST /api/login` para recibir un token Bearer con vigencia de dos horas. En Postman, agregue el token en Authorization > Bearer Token para llamar a las rutas protegidas. `GET /api/me` devuelve la identidad autenticada y `POST /api/logout` revoca el token utilizado. No comparta tokens ni incluya `.env` en Git.

| Método | Ruta | Respuesta exitosa |
| --- | --- | --- |
| GET | `/api/hola` | 200, saludo en JSON |
| POST | `/api/login` | 200, token e información pública del usuario |
| GET | `/api/me` | 200, usuario autenticado (requiere token) |
| POST | `/api/logout` | 200, token revocado (requiere token) |
| GET | `/api/personas` | 200, arreglo de personas |
| GET | `/api/personas/{id}` | 200, persona encontrada |
| POST | `/api/personas` | 201, persona creada |
| PUT | `/api/personas/{id}` | 200, persona actualizada |
| DELETE | `/api/personas/{id}` | 204, cuerpo vacío |

POST y PUT requieren `dni` como texto de trece dígitos, `nombre` como texto de hasta cien caracteres y `fecha_nacimiento` en formato `AAAA-MM-DD` hasta el día de hoy. PUT permite conservar el DNI del registro. Un identificador inexistente devuelve 404 y una solicitud con datos inválidos devuelve 422 con los errores agrupados por campo.

## Verificación en Postman

Importe [la colección](postman/III-UNIDAD-ISC305.postman_collection.json) y ajuste `baseUrl` al puerto de Artisan. La colección original corresponde al CRUD anterior y no incluye todavía los pasos de autenticación. Cree primero una solicitud `POST /api/login` con `username` y `password` en JSON; copie el `access_token` en la autorización Bearer de las solicitudes protegidas. Use únicamente datos ficticios y no exporte la colección con tokens reales.

Para verificar en MySQL que la persona eliminada dejó de existir, use `SELECT id, dni, nombre FROM isc305_unidad3.personas ORDER BY id;` y compare con el resultado del listado.

## Conceptos

- **Ruta.** Vincula un método HTTP y una URL con el código que atiende la solicitud.
- **Controlador.** Recibe la solicitud, valida los datos cuando corresponde y construye la respuesta.
- **Modelo.** Representa una fila de la tabla `personas` y permite consultarla o guardarla con Eloquent.
- **Migración.** Define un cambio versionado en la estructura de la base de datos y cómo revertirlo.
- **JSON.** Formato de texto que la API usa para intercambiar objetos y arreglos.
- **Código de estado.** Número HTTP que indica el resultado de la solicitud, como 201 al crear una persona o 422 cuando hay errores de validación.
