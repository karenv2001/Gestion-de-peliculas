# Sistema de Gestión de Películas

Proyecto de la asignatura **Aplicaciones Web** (UNIANDES, sexto semestre). Es una aplicación web hecha con **PHP y MySQL** para administrar películas y actores, y para indicar qué actor participa en cada película y qué personaje interpreta.

## ¿Qué hace?

- Registrar, ver, editar y eliminar **películas** (título, género, año, director).
- Registrar, ver, editar y eliminar **actores** (nombre, apellido, fecha de nacimiento, nacionalidad).
- Ver el **reparto** de cada película, asignarle actores con el personaje que hacen y quitarlos.
- Validar los datos de los formularios antes de guardarlos (campos obligatorios, año válido, fecha de nacimiento que no sea futura y que un actor no se repita en la misma película).
- Mostrar mensajes de confirmación o de error después de cada acción.

## Tecnologías

- PHP 8 con PDO (consultas preparadas)
- MySQL / MariaDB
- HTML, CSS y Bootstrap 5
- Variables de sesión de PHP para los mensajes

## Base de datos

El archivo `database/script.sql` crea la base `gestion_peliculas` con tres tablas:

| Tabla | Campos |
|---|---|
| `Peliculas` | pelicula_id, titulo, genero, anio, director |
| `Actores` | actor_id, nombre, apellido, fecha_nacimiento, nacionalidad |
| `Pelicula_Actor` | id, pelicula_id, actor_id, personaje |

Una película puede tener muchos actores y un actor puede salir en muchas películas, por eso se usa la tabla intermedia `Pelicula_Actor` (relación muchos a muchos), con claves foráneas y una restricción para que no se repita el mismo actor en la misma película. El campo `año` se guardó como `anio` para evitar problemas con la ñ; en pantalla se muestra como "Año".

El script también inserta datos de ejemplo (5 películas, 6 actores y 13 participaciones).

## Estructura del proyecto

```
Gestion-de-peliculas/
├── index.php                 Página de inicio con resumen
├── config/conexion.php       Conexión a la base de datos y funciones auxiliares
├── includes/                 Encabezado (menú) y pie de página
├── peliculas/                index, formulario, eliminar y reparto
├── actores/                  index, formulario y eliminar
├── assets/css/estilos.css    Estilos propios
├── database/script.sql       Script de la base de datos
└── README.md
```

## Cómo ejecutarlo

1. Instalar XAMPP (o cualquier servidor con PHP y MySQL) y encender **Apache** y **MySQL**.
2. Copiar la carpeta del proyecto dentro de `C:\xampp\htdocs\`.
3. Abrir phpMyAdmin o MySQL Workbench y ejecutar el archivo `database/script.sql`.
4. Revisar `config/conexion.php`. Por defecto usa host `localhost`, puerto `3306`, usuario `root` y sin contraseña. Si tu MySQL usa otro puerto, cámbialo en la variable `$puerto`.
5. Entrar desde el navegador a `http://localhost/Gestion-de-peliculas/` (si cambiaste el puerto de Apache, agrégalo a la dirección, por ejemplo `http://localhost:8080/Gestion-de-peliculas/`).

## Autora

Karen Jacqueline Vilela Vásquez, Ingeniería de Software, UNIANDES.
