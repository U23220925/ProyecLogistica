# Sistema de Gestión de Envíos – Logística Integral Perú

Solución de estandarización y automatización de ambientes de desarrollo utilizando **Docker** y **Docker Compose**. Permite levantar un servidor web con **Apache + PHP 8.4** y una base de datos **MySQL 8.4** de forma aislada, reproducible y sin instalaciones locales.

## Requisitos previos
* Docker Desktop o Docker Engine + Docker Compose v2.
* Git.

## Estructura del proyecto
* `Dockerfile`: Imagen personalizada `logistica-web:1.0` basada en `php:8.4-apache` con extensión `mysqli`.
* `compose.yaml`: Orquestación de servicios `web` y `mysql`, red, volumen persistente y healthcheck.
* `database/init.sql`: Creación automática de la tabla `envios` y carga de 10 registros iniciales.
* `www/`: Código fuente de la aplicación web montado mediante Bind Mount.
* `.env.example`: Plantilla de variables de entorno.

## Configuración y ejecución
1. Clonar el repositorio:
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd proyecto-logistica
   ```
2. Crear el archivo de variables de entorno a partir de la plantilla:
   ```bash
   cp .env.example .env
   ```
3. Construir y levantar los contenedores:
   ```bash
   docker compose up -d --build
   ```

## Accesos
* **Aplicación Web:** `http://localhost:8090`
* **Consulta de Envíos:** `http://localhost:8090/envios.php`
* **Base de Datos MySQL (Puerto externo):** `localhost:3308`

## Comandos de administración
* Ver estado de contenedores: `docker compose ps`
* Ver logs en tiempo real: `docker compose logs -f`
* Detener y eliminar contenedores (conservando datos): `docker compose down`
* Detener y eliminar contenedores **incluyendo volúmenes**: `docker compose down -v`

## Persistencia de datos
Los datos de MySQL se almacenan en el volumen nombrado `logistica-data`. Al ejecutar `docker compose down`, los contenedores se eliminan pero la información persiste. El script `init.sql` solo se ejecuta cuando el volumen `logistica-data` se crea vacío por primera vez.
