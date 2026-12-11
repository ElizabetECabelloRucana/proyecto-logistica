# Implementación y automatización de ambientes de desarrollo mediante Docker

## 1. Descripción del proyecto

El presente proyecto consiste en implementar y automatizar un ambiente de desarrollo utilizando Docker, con el propósito de facilitar la configuración, ejecución y administración de una aplicación web conectada a una base de datos.

El caso de estudio corresponde a la empresa ficticia **Logística Integral Perú**, que requiere un entorno de desarrollo organizado y reproducible para gestionar información relacionada con sus envíos.

Para ello, se utilizarán contenedores Docker, Docker Compose, PHP, Apache y MySQL.

## 2. Tecnologías utilizadas

- Docker Desktop.
- Docker Compose.
- PHP 8.4.
- Apache.
- MySQL 8.4.
- HTML.
- Git y GitHub.

## 3. Estructura del proyecto

```text
proyecto-logistica/
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .gitignore
├── .env                # Configuración local (no se sube a GitHub)
├── .env.example        # Plantilla de variables de entorno
├── README.md
├── database/
│   └── init.sql        # Script de inicialización de MySQL
└── www/
    ├── index.html
    └── envios.php
```

## 4. Requisitos previos

Para ejecutar el proyecto se necesita:

- Tener instalado Docker Desktop.
- Tener habilitado WSL 2 en Windows.
- Contar con Git para clonar el repositorio.
- Disponer de conexión a Internet para descargar las imágenes necesarias.

### 4.1. Imagen web personalizada (Dockerfile)

El servidor web utiliza una imagen personalizada llamada `logistica-web:1.0`, construida con el Dockerfile del proyecto.

| Característica | Valor |
|---|---|
| Imagen base | `php:8.4-apache` |
| Imagen resultante | `logistica-web:1.0` |
| Extensión PHP | `mysqli` |
| Directorio de trabajo | `/var/www/html` |
| Puerto interno | `80` |

Construir la imagen individualmente:

```bash
docker build -t logistica-web:1.0 .
```

Verificar que la extensión mysqli está disponible:

```bash
docker run --rm logistica-web:1.0 php -m
```

La extensión `mysqli` se instala durante la construcción de la imagen. La carpeta `www/` se monta mediante Bind Mount sobre `/var/www/html`, según la configuración de `compose.yaml`.

## 5. Configuración del proyecto

Después de clonar el repositorio, se debe crear el archivo `.env` tomando como referencia `.env.example`.

En Windows:

```cmd
copy .env.example .env
```

En Linux / macOS:

```bash
cp .env.example .env
```

El archivo `.env` contiene las siguientes variables de configuración:

| Variable | Descripción |
|---|---|
| `MYSQL_ROOT_PASSWORD` | Contraseña del usuario administrador de MySQL. |
| `MYSQL_DATABASE` | Nombre de la base de datos. |
| `MYSQL_USER` | Usuario de la aplicación. |
| `MYSQL_PASSWORD` | Contraseña del usuario de la aplicación. |
| `WEB_PORT` | Puerto de acceso al servidor web. |
| `MYSQL_PORT` | Puerto de acceso a MySQL desde el equipo anfitrión. |

**Importante:** El archivo `.env` contiene credenciales locales y está excluido del repositorio mediante `.gitignore`. No debe compartirse públicamente ni subirse a GitHub.

## 6. Ejecución del proyecto

### 6.1. Clonar el repositorio

```bash
git clone https://github.com/ElizabetECabelloRucana/proyecto-logistica.git
cd proyecto-logistica
```

### 6.2. Crear el archivo de configuración

En Windows:

```cmd
copy .env.example .env
```

En Linux / macOS:

```bash
cp .env.example .env
```

Si es necesario, editar el archivo `.env` para establecer las credenciales y puertos correspondientes.

### 6.3. Construir y levantar los servicios

```bash
docker compose up -d --build
```

Este comando construye la imagen personalizada y levanta los servicios web y de base de datos.

### 6.4. Verificar los contenedores

```bash
docker compose ps
```

Visualizar los registros de los servicios:

```bash
docker compose logs -f
```

## 7. Acceso a la aplicación

Una vez levantados los servicios, se puede acceder mediante las siguientes direcciones:

- Página principal: http://localhost:8090
- Aplicación de envíos: http://localhost:8090/envios.php
- Servidor MySQL desde el equipo anfitrión: `localhost:3308`

Para la conexión desde el contenedor web, se utiliza el nombre del servicio MySQL (`mysql`) y el puerto interno `3306`.

## 8. Administración de contenedores

Detener los servicios:

```bash
docker compose stop
```

Iniciar nuevamente los servicios:

```bash
docker compose start
```

Reiniciar los servicios:

```bash
docker compose restart
```

Reconstruir la imagen web:

```bash
docker compose build --no-cache
```

Visualizar los contenedores activos:

```bash
docker compose ps
```

Consultar los registros:

```bash
docker compose logs -f web
docker compose logs -f mysql
```

Acceder a MySQL desde el contenedor:

```bash
docker compose exec mysql mysql -u root -p
```

El sistema solicitará la contraseña del usuario administrador configurada en `.env`.

Detener y eliminar los contenedores:

```bash
docker compose down
```

**Advertencia:** El siguiente comando elimina también los volúmenes asociados:

```bash
docker compose down -v
```

## 9. Persistencia de datos

El proyecto utiliza un volumen de Docker denominado `logistica-data` para conservar la información almacenada en MySQL, incluso cuando los contenedores se detienen o eliminan mediante `docker compose down`.

- `docker compose down` elimina los contenedores y la red, pero conserva el volumen `logistica-data`.
- `docker compose down -v` elimina también el volumen, por lo que se pierden los datos almacenados.
- Para conservar la información, se recomienda utilizar `docker compose down` sin la opción `-v`.

El archivo `database/init.sql` contiene el script de inicialización de la base de datos y sus registros iniciales. Docker lo ejecuta automáticamente cuando MySQL inicializa un volumen de datos nuevo. Si el volumen ya existe, el script no vuelve a ejecutarse automáticamente.