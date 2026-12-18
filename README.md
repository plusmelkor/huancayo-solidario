# Huancayo Solidario – Red de voluntariado

Aplicación web que conecta a **voluntarios** con **organizaciones sociales** de la provincia de Huancayo (comedores populares, ONG, colectivos vecinales, parroquias, hogares de adultos mayores). Las organizaciones publican actividades, los voluntarios postulan y, al registrar la asistencia, cada voluntario acumula horas y recibe una **constancia con código de verificación**.

Proyecto final del curso **Programación Web** – Universidad Continental.
Framework: **Laravel 12** (patrón MVC) · Base de datos: **MySQL** · Interfaz: **Bootstrap 5**.

---

## Problema que atiende

Muchas organizaciones de Huancayo necesitan manos para jornadas puntuales (preparar raciones, reforzamiento escolar, limpieza del río Shullcas, acompañar adultos mayores), pero convocan por WhatsApp o Facebook: la convocatoria se pierde, no saben cuántos irán y no queda registro de lo aportado. Del otro lado, estudiantes y vecinos que quieren ayudar no saben dónde ni con quién, ni pueden acreditar sus horas.

## Roles

| Rol | Qué puede hacer |
|---|---|
| **Voluntario** | Buscar actividades por área y distrito, postular, cancelar a tiempo, ver sus horas y descargar constancias. |
| **Organización** | Registrar sus datos, crear/editar/eliminar actividades (CRUD), aceptar o no seleccionar postulantes, registrar asistencia y horas. Solo publica cuando el administrador la **verifica**. |
| **Administrador** | Verificar o revocar organizaciones, CRUD de áreas y distritos, activar/desactivar cuentas, ver indicadores de impacto. |

## Funcionalidades

- Registro con elección de tipo de cuenta y consentimiento de datos (Ley N.º 29733).
- Catálogo público con búsqueda y filtros; directorio de organizaciones verificadas.
- Control de vacantes: no se aceptan más voluntarios que vacantes.
- Constancias imprimibles (o guardables en PDF desde el navegador) y verificación pública en `/verificar`.
- Panel del administrador con horas por área y actividades por distrito.
- Diseño responsive, botón **A+** para agrandar la letra, navegación por teclado y etiquetas accesibles.

## Requisitos de la consigna

| Requisito | Dónde está |
|---|---|
| Arquitectura MVC con framework | `app/Models`, `app/Http/Controllers`, `resources/views` |
| CRUD completo | Actividades (organización), áreas y distritos (admin) |
| Autenticación y autorización | `AuthController`, middleware `EnsureRol`, políticas en `app/Policies` |
| Diseño responsive | Bootstrap 5 + `public/css/app.css` |
| Seguridad web básica | Ver sección siguiente |
| Documentación del código | Comentarios en cada clase y en este README |

## Seguridad aplicada

- **Contraseñas cifradas** con bcrypt (cast `hashed`) y política de mínimo 8 caracteres con letras y números.
- **CSRF**: todos los formularios usan `@csrf`.
- **XSS**: toda salida usa `{{ }}`, que escapa HTML; los textos largos usan `nl2br(e(...))`.
- **Inyección SQL**: Eloquent y consultas parametrizadas; nunca se concatena texto del usuario al SQL.
- **Asignación masiva**: `rol`, `activo` y `verificada` no están en `$fillable`; nadie puede darse permisos desde un formulario.
- **Autorización** por rol (middleware) y por dueño del recurso (políticas): una organización no puede tocar actividades ni postulantes de otra.
- **Límite de intentos** en el login (5 por minuto) y en el registro.
- **Sesión**: se regenera al ingresar y se invalida al salir; las cuentas desactivadas se expulsan.
- **Cabeceras HTTP**: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy` y `Content-Security-Policy` (esta última fuera del modo depuración).
- **Privacidad**: el correo y el celular del voluntario solo los ve la organización después de aceptarlo.

---

## Instalación en Windows (XAMPP + Composer)

Requisitos: XAMPP con PHP 8.2 o superior, Composer y Git.

**1. Crear el proyecto Laravel base**

```bat
cd C:\proyectos
composer create-project laravel/laravel huancayo-solidario
```

**2. Copiar encima los archivos de este proyecto**

Descomprime el zip y copia su contenido sobre la carpeta `huancayo-solidario`, aceptando **reemplazar** los archivos que ya existan (`routes/web.php`, `bootstrap/app.php`, `app/Models/User.php`, etc.).

**3. Crear la base de datos**

Inicia Apache y MySQL en el panel de XAMPP. En phpMyAdmin (`http://localhost/phpmyadmin`) crea la base `huancayo_solidario` con cotejamiento `utf8mb4_unicode_ci`.

**4. Configurar el `.env`**

Edita estas líneas del archivo `.env`:

```env
APP_NAME="Huancayo Solidario"
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=huancayo_solidario
DB_USERNAME=root
DB_PASSWORD=
```

Si las líneas `DB_HOST`, `DB_PORT`, etc. empiezan con `#`, quítale el `#`.

**5. Migrar, cargar datos de demostración y ejecutar**

```bat
cd huancayo-solidario
php artisan migrate:fresh --seed
php artisan serve
```

Abre `http://127.0.0.1:8000`.

**6. Ejecutar las pruebas automáticas**

```bat
php artisan test
```

Las pruebas usan una base SQLite en memoria; no tocan tu base MySQL.

## Cuentas de demostración

Contraseña de todas: `password123`. Todas las personas y organizaciones son **ficticias**.

| Rol | Correo |
|---|---|
| Administrador | admin@huancayosolidario.pe |
| Organización verificada | org1@huancayosolidario.pe (Asociación Manos Wancas) |
| Organización verificada | org2@huancayosolidario.pe (Comedor Popular Virgen de Cocharcas) |
| Organización sin verificar | org4@huancayosolidario.pe |
| Voluntario con horas | voluntario1@huancayosolidario.pe |

## Estructura de la base de datos

| Tabla | Contenido |
|---|---|
| `users` | Usuarios con su `rol` (voluntario, organizacion, admin), celular, distrito y estado |
| `organizaciones` | Datos de la organización, su responsable y si está verificada |
| `areas` | Áreas de voluntariado (educación, adulto mayor, alimentación, ambiente…) |
| `distritos` | Distritos de la provincia de Huancayo |
| `actividades` | Convocatorias: fecha, lugar, vacantes, horas y estado |
| `postulaciones` | Relación voluntario–actividad: estado, horas y código de constancia |

## Archivos principales

```
app/
  Http/Controllers/            Controladores públicos, de autenticación y de perfil
  Http/Controllers/Voluntario  Postulaciones y horas
  Http/Controllers/Organizacion Panel, CRUD de actividades y postulantes
  Http/Controllers/Admin       Panel, verificación, áreas, distritos, usuarios
  Http/Middleware/             EnsureRol (roles) y SecurityHeaders (cabeceras)
  Http/Requests/               Validación de registro, actividades y organización
  Models/                      User, Organizacion, Actividad, Postulacion, Area, Distrito
  Policies/                    Quién puede ver o modificar actividades y postulaciones
database/migrations/           Tablas del sistema
database/seeders/              Catálogos y datos de demostración
resources/views/               Vistas Blade
lang/es/                       Mensajes de validación en español
tests/Feature/                 Pruebas automáticas
```

## Librerías y licencias

| Recurso | Uso | Licencia |
|---|---|---|
| [Laravel](https://laravel.com) | Framework MVC | MIT |
| [Bootstrap 5.3](https://getbootstrap.com) | Estilos responsive (vía jsDelivr) | MIT |
| [Bootstrap Icons 1.11](https://icons.getbootstrap.com) | Íconos (vía jsDelivr) | MIT |
| [PHPUnit](https://phpunit.de) | Pruebas automáticas (incluido en Laravel) | BSD-3-Clause |

El código propio de este proyecto es original y fue escrito para el curso.
