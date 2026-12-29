# Legajo

Aplicación web desarrollada con Laravel para administrar información de empleados y organizar su relación con áreas, cargos y roles. También permite registrar información geográfica de nacimiento.

Es un proyecto de portafolio centrado en operaciones de gestión de empleados y persistencia relacional.

## Funcionalidades

- Registro y consulta de empleados.
- Asociación de empleados con áreas, cargos y roles.
- Registro de país, departamento y ciudad de nacimiento.
- Carga inicial de catálogos mediante seeders.
- Registro de cambios en una tabla de logs.

**Alcance:** la aplicación no calcula salarios ni genera pagos. Los catálogos se administran mediante seeders y no cuentan con pantallas de mantenimiento.

## Stack tecnológico

- PHP
- Laravel 8
- MySQL 8
- Docker y Docker Compose

El contenedor utiliza PHP 8.1, compatible con la versión de Laravel del proyecto.

## Requisitos

- Docker.
- Docker Compose.

No es necesario instalar PHP ni MySQL directamente en el equipo: los servicios se ejecutan en contenedores.

## Configuración y ejecución

1. Desde la raíz del proyecto, crea el archivo de entorno:

```bash
copy .env.example .env
```

2. Verifica la configuración local de la aplicación y la base de datos:

```dotenv
APP_URL=http://127.0.0.1:8088
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=pp_nomi
DB_USERNAME=pp_nomi
DB_PASSWORD=pp_nomi
```

Estos valores corresponden al entorno Docker local del proyecto. No son credenciales para producción.

3. Construye e inicia el entorno:

```bash
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
docker compose up app
```

La aplicación queda disponible en `http://127.0.0.1:8088`.

Los datos de demostración se definen en `database/seeders`.

## Detener el entorno

```bash
docker compose stop
docker compose up app
```

Para reiniciar la base de datos desde cero es necesario eliminar el volumen de Docker correspondiente. Esta operación elimina los datos almacenados en ese volumen.

## Modelo funcional y consideraciones

- El registro público de usuarios está deshabilitado; el acceso utiliza los usuarios definidos por los seeders.
- Las áreas, cargos y roles se cargan inicialmente mediante seeders.
- Los cambios se registran en la tabla `logs`; no existe una pantalla de auditoría.
- Las relaciones de empleados utilizan algunas claves foráneas con eliminación en cascada. Antes de modificar estas reglas debe revisarse el impacto sobre los registros relacionados.
- El proyecto no cuenta todavía con pruebas específicas para los flujos de empleados; la carpeta `tests/` conserva las pruebas de ejemplo de Laravel.

## Repositorio

[Ver código fuente en GitHub](https://github.com/CarlosBustos97/legajo)

## Autor

**Carlos Bustos** — Backend Developer

[GitHub](https://github.com/CarlosBustos97) · [Portafolio](https://carlosbustos97.github.io/)