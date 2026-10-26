# Legajo

Aplicación Laravel 8 para registrar empleados, asignarles área, cargo y roles, y guardar país, departamento y ciudad de nacimiento. No calcula salarios ni genera pagos. Los catálogos de áreas, cargos y roles se cargan con los seeders; no hay pantallas para editarlos.

## Requisitos

- Docker, con Docker Compose.
- No hace falta PHP ni MySQL en el sistema. El contenedor usa PHP 8.1, que es compatible con Laravel 8.75. El PHP 8.3 del sistema no se usa para arrancar esta aplicación.
- Base de datos: MySQL 8.0, solo dentro de la red de Compose. No publica el puerto de MySQL en la máquina.

## Arranque

Desde esta carpeta:

```text
copy .env.example .env
```

En `.env`, deja estos valores locales. No copies este archivo a ningún sitio público.

```text
APP_URL=http://127.0.0.1:8088
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=pp_nomi
DB_USERNAME=pp_nomi
DB_PASSWORD=pp_nomi
```

`DB_PASSWORD` es la misma contraseña local que `docker-compose.yml`. No es una credencial de producción.

```text
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
docker compose up app
```

La aplicación queda en http://127.0.0.1:8088. El usuario y la contraseña de demostración están en `database/seeders/UserSeeder.php`. Son datos ficticios para esta máquina.

`php artisan migrate` también ejecuta los seeders que cada migración llama. Vuelve a sembrar solo una base vacía. No ejecutes `migrate:fresh` sobre una base que quieras conservar.

## Parar y volver a empezar

```text
docker compose stop
docker compose up app
```

Para una base nueva, hay que borrar el volumen de Docker de este proyecto. Eso elimina los datos de demostración de ese volumen. No lo hagas si el volumen tiene algo que quieras guardar.

## Limitaciones

- El registro público de usuarios está cerrado. El acceso es con los usuarios del seeder.
- No hay pantalla de auditoría. Los cambios se escriben en la tabla `logs`.
- No hay mantenimiento de áreas, cargos ni roles fuera de los seeders.
- Las claves foráneas de empleados usan `onDelete('cascade')`. Borrar una ciudad, un área, un cargo o un jefe puede borrar empleados. No está cambiado: hace falta confirmación antes de tocar las migraciones.
- No hay pruebas de los flujos de empleados. `tests/` solo trae los ejemplos de Laravel.

## Repositorio

El código está en `https://github.com/CarlosBustos97/legajo`. Las clases, las tablas y el nombre de la base de datos local no cambiaron.
