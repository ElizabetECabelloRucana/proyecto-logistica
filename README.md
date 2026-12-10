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
├── Dockerfile          # Imagen web: php:8.4-apache + extension mysqli
├── compose.yaml        # Servicios mysql y web, red y volumen
├── .dockerignore       # Archivos excluidos del build de la imagen
├── .gitignore          # Archivos excluidos de Git
├── .env                # Credenciales y puertos locales (no se sube a GitHub)
├── .env.example        # Plantilla de variables de entorno
├── README.md           # Documentación del proyecto
├── database/
│   └── init.sql        # Script de inicialización de MySQL
└── www/                # Código fuente de la aplicación (Bind Mount)
    ├── index.html      # Página de inicio
    └── envios.php      # Página PHP de envíos
```

## 4. Requisitos previos

Para ejecutar el proyecto se necesita:

- Tener instalado Docker Desktop.
- Tener habilitado WSL 2 en Windows.
- Contar con Git para clonar el repositorio.
- Disponer de conexión a Internet para descargar las imágenes necesarias.

## 4.1 Imagen web personalizada (Dockerfile)

El servidor web usa una imagen propia, `logistica-web:1.0`, construida con el `Dockerfile` del proyecto:

| Característica | Valor |
|---|---|
| Imagen base | `php:8.4-apache` |
| Imagen resultante | `logistica-web:1.0` |
| Extensión PHP | `mysqli` (instalada durante el build) |
| Directorio de trabajo | `/var/www/html` |
| Puerto interno | `80` |

Construir solo la imagen:

```bash
docker build -t logistica-web:1.0 .
```

Verificar que `mysqli` está disponible:

```bash
docker run --rm logistica-web:1.0 php -m
```

**Nota:** La extensión `mysqli` se instala durante el build de la imagen, por lo que no es necesario instalar nada manualmente dentro del contenedor. La carpeta `www/` se monta mediante Bind Mount sobre `/var/www/html` (definido en `compose.yaml`).

## 5. Configuración del proyecto

Después de clonar el repositorio, se debe crear el archivo `.env` tomando como referencia `.env.example`.

Este archivo contiene las variables de entorno necesarias para configurar los servicios de la aplicación y la base de datos.

**Importante:** El archivo `.env` contiene credenciales locales y no debe subirse al repositorio de GitHub.

## 6. Ejecución del proyecto

Pasos previos:

1. Clonar el repositorio y entrar a la carpeta del proyecto:

```bash
git clone https://github.com/ElizabetECabelloRucana/proyecto-logistica.git
cd proyecto-logistica
```

2. Crear el archivo `.env` a partir de `.env.example`:

Windows:

```bash
copy .env.example .env
```

Linux / Mac:

```bash
cp .env.example .env
```

3. Construir y levantar los servicios:

```bash
docker compose up -d --build
```

Para verificar los contenedores:

```bash
docker compose ps
```

Para visualizar los registros:

```bash
docker compose logs -f
```

## 7. Acceso a la aplicación

La aplicación web estará disponible mediante:

- Aplicación web: http://localhost:8090
- Base de datos MySQL: localhost:3308

## 8. Administración de contenedores

Detener los servicios:

```bash
docker compose stop
```

Detener y eliminar los contenedores:

```bash
docker compose down
```

Eliminar los contenedores y los volúmenes asociados:

```bash
docker compose down -v
```

**Nota:** El comando `docker compose down -v` elimina los datos almacenados en los volúmenes del proyecto.

## 9. Persistencia de datos

El proyecto utiliza un volumen de Docker para conservar la información almacenada en MySQL, incluso cuando los contenedores se detienen o eliminan mediante `docker compose down`.

- `docker compose down` elimina los contenedores y la red `logistica-network`, pero conserva el volumen `logistica-data`, por lo que los datos de MySQL se mantienen.
- `docker compose down -v` además elimina el volumen `logistica-data`; al volver a levantar los servicios, MySQL se inicializa vacío y los datos se pierden.
- Para conservar la información, usar `docker compose down` sin la opción `-v`.

## 10. Equipo del proyecto

Proyecto académico desarrollado para el curso **Herramientas de Desarrollo**.

