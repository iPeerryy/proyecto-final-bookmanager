# BookManager — Documentación del Proyecto Final

**Estudiante:** _[tu nombre]_
**Materia:** Programación IV
**URL pública:** _[http://tusitio.rf.gd]_
**Repositorio:** _[https://github.com/tu_usuario/bookmanager]_

---

## 1. Despliegue en InfinityFree

_[Captura 1: panel de InfinityFree con la cuenta/sitio creado]_

_[Captura 2: sección "MySQL Databases" con la base de datos creada]_

_[Captura 3: phpMyAdmin remoto con las tablas importadas]_

_[Captura 4: Online File Manager mostrando htdocs con los archivos subidos]_

_[Captura 5: la aplicación funcionando en la URL pública]_

Pasos realizados:

1. Creación de la cuenta y del subdominio gratuito.
2. Creación de la base de datos MySQL e importación de `dblibreria.sql` desde phpMyAdmin.
3. Actualización de `config/config.php` con el host, base de datos, usuario y contraseña remotos.
4. Subida de los archivos a la carpeta `htdocs`.
5. Prueba de creación, edición y eliminación de registros en el servidor remoto.

## 2. Arquitectura POO

El proyecto separa **conexión**, **modelos** (lógica de negocio y acceso a datos) y **vistas** (presentación).

**`Database` (config/database.php).** Encapsula la conexión PDO. Las credenciales son propiedades **privadas** cargadas en el constructor desde `config.php`. El método `getConnection()` crea la conexión una sola vez y la configura para lanzar excepciones, devolver arrays asociativos y usar sentencias preparadas reales (`ATTR_EMULATE_PREPARES = false`).

**`Model` (clase abstracta).** Base de todos los modelos. Recibe el objeto PDO por el constructor (**inyección de dependencias**) y centraliza el manejo de errores de validación (`getErrors()`, `addError()`). Al ser abstracta no puede instanciarse.

**`CrudInterface` (interfaz).** Define el contrato `getAll()`, `getById()`, `create()`, `update()` y `delete()`. `Tienda` y `Titulo` la implementan, lo que garantiza que ambos módulos ofrecen las mismas operaciones.

**`Tienda` y `Titulo` (herencia + encapsulamiento).** Extienden `Model` e implementan `CrudInterface`. Cada columna de la tabla es una **propiedad privada**; solo se asigna mediante el método privado `fill()`, que normaliza los datos, y se valida con `validate()` antes de ejecutar cualquier `INSERT` o `UPDATE`. Desde fuera solo se leen con getters.

**`Publicador` (composición).** `Titulo` contiene un objeto `Publicador` que usa para cargar el `<select>` de editoriales (`getPublicadores()`) y para validar que la editorial elegida existe.

**Vistas.** Cada página incluye `init.php` (sesión, clases y conexión), instancia el modelo (`$tiendaModel = new Tienda($db)`), llama a sus métodos y pinta el resultado con la plantilla Bootstrap (`header.php` / `footer.php`). Los formularios de crear y editar comparten un parcial `_form.php`.

## 3. Seguridad

- **Sentencias preparadas** en todas las consultas: los valores del usuario nunca se concatenan en el SQL.
- **Escape de salida** con `htmlspecialchars` (función `e()`) contra XSS.
- **Token CSRF** en todos los formularios; la eliminación solo se ejecuta por POST tras una confirmación.
- **Credenciales fuera del repositorio**: `config/config.php` está en `.gitignore`.
- **Integridad**: no se eliminan tiendas o títulos con ventas, derechos o autores relacionados.
