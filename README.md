# BookManager — Sistema de Gestión de Librería

Aplicación web en **PHP 8 orientado a objetos** + **MySQL (PDO)** para gestionar el inventario de libros (`titulos`) y la red de distribución (`tiendas`) de la base de datos `dblibreria`. Interfaz con un dashboard en **Bootstrap 5**.

- CRUD completo de **Tiendas** y **Títulos** (listar, buscar, crear, editar, eliminar).
- El formulario de Títulos carga las **editoriales** desde `publicadores` en un `<select>`.
- Validaciones en PHP (campos obligatorios, longitudes, precio/avance no negativos, fecha válida, códigos únicos).
- **Seguridad**: solo sentencias preparadas PDO, escape de salida (`htmlspecialchars`), token CSRF en todos los formularios, borrado únicamente por POST.
- No permite eliminar registros que tienen ventas, derechos o autores asociados (integridad de datos).

## Estructura

```
bookmanager/
├── assets/            CSS, JS e imágenes de la plantilla
├── config/
│   ├── database.php        Clase Database (conexión PDO)
│   ├── config.example.php  Plantilla de credenciales (se sube a GitHub)
│   └── config.php          Credenciales reales (NO se sube: .gitignore)
├── database/
│   └── dblibreria.sql      Script para importar en phpMyAdmin
├── includes/
│   ├── init.php        Arranque: sesión, clases, conexión $db
│   ├── helpers.php     e(), flash(), CSRF, formateo
│   ├── header.php      <head>, sidebar y topbar
│   ├── footer.php      Cierre de HTML y scripts
│   └── db_error.php    Página de error amigable
├── models/
│   ├── Model.php           Clase base abstracta (PDO + errores de validación)
│   ├── CrudInterface.php   Interfaz con getAll/getById/create/update/delete
│   ├── Tienda.php          Modelo de tiendas
│   ├── Titulo.php          Modelo de títulos (usa Publicador)
│   └── Publicador.php      Modelo de editoriales (solo lectura)
├── views/
│   ├── tiendas/   index.php, crear.php, editar.php, eliminar.php, _form.php
│   └── titulos/   index.php, crear.php, editar.php, eliminar.php, _form.php
└── index.php      Dashboard (estadísticas)
```

## Instalación local (XAMPP)

1. Copia la carpeta `bookmanager` dentro de `C:\xampp\htdocs\`.
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
3. Abre <http://localhost/phpmyadmin>, crea la base de datos `dblibreria` (cotejamiento `utf8mb4_general_ci`), selecciónala y en **Importar** sube `database/dblibreria.sql`.
4. Copia `config/config.example.php` como `config/config.php` (ya viene creado con los valores por defecto de XAMPP: `localhost`, `root`, sin contraseña).
5. Visita <http://localhost/bookmanager/>.

## Publicación en InfinityFree

1. Crea la cuenta y el sitio (subdominio gratuito, p. ej. `milibreria.rf.gd`).
2. En el panel → **MySQL Databases**, crea la base de datos `dblibreria`. Anota **MySQL Host Name**, **Database Name**, **Username** y la contraseña (es la de tu cuenta de hosting/vPanel).
3. Abre **phpMyAdmin** desde el panel, selecciona la base de datos y en **Importar** sube `database/dblibreria.sql`. (El script no lleva `CREATE DATABASE`, así que funciona tal cual.)
4. Edita `config/config.php` con los datos remotos:
   ```php
   'host'   => 'sqlXXX.infinityfree.com',
   'dbname' => 'if0_XXXXXXXX_dblibreria',
   'user'   => 'if0_XXXXXXXX',
   'pass'   => 'tu_contraseña',
   'debug'  => false,
   ```
5. En **Online File Manager** (o por FTP con FileZilla), entra a `htdocs/` y sube: `assets/`, `config/`, `includes/`, `models/`, `views/`, `index.php` y `.htaccess`. La carpeta `database/` no hace falta en el servidor.
6. Visita tu URL, entra en **Tiendas** y **Títulos** y crea un registro para comprobar que se escribe en la base de datos remota.

## GitHub

```bash
git init
git add .
git commit -m "BookManager: CRUD de tiendas y títulos con PHP POO y PDO"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bookmanager.git
git push -u origin main
```

`config/config.php` está en `.gitignore`: en el repositorio solo queda la plantilla `config.example.php`, sin contraseñas.

## Pruebas rápidas

| Acción | Resultado esperado |
|---|---|
| Crear tienda con nombre vacío | Error "El nombre de la tienda no puede estar vacío." |
| Crear título con precio `-5` | Error "El precio no puede ser negativo." |
| Crear tienda con ID existente (7066) | Error de ID duplicado |
| Eliminar tienda 7066 | Bloqueado: tiene ventas asociadas |
| Crear tienda 9999 y eliminarla | Se elimina correctamente |
| Eliminar título MC3026 | Se elimina (no tiene relaciones) |
