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
├── .env.example
├── README.md
├── database/
│   └── init.sql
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

## 5. Configuración del proyecto

Después de clonar el repositorio, se debe crear el archivo `.env` tomando como referencia `.env.example`.

Este archivo contiene las variables de entorno necesarias para configurar los servicios de la aplicación y la base de datos.

**Importante:** El archivo `.env` contiene credenciales locales y no debe subirse al repositorio de GitHub.

## 6. Ejecución del proyecto

Una vez configurado el archivo `.env`, ejecutar:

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

## 10. Integrantes del equipo

Proyecto académico desarrollado para el curso **Herramientas de Desarrollo**.

Los integrantes y sus responsabilidades se detallan en la distribución de trabajo del equipo.

