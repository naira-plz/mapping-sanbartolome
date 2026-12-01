# Mapping San Bartolomé

Portal turístico desarrollado con WordPress y Docker Compose para dar a conocer el patrimonio histórico y cultural del municipio de San Bartolomé, en Lanzarote.

## 1. Descripción del proyecto

Mapping San Bartolomé es una página web que permite descubrir lugares de interés turístico del municipio mediante fichas informativas y mapas interactivos.

El proyecto está desarrollado como parte del ciclo formativo de Sistemas Microinformáticos y Redes (SMR).

## 2. Tecnologías utilizadas

- **WordPress:** sistema de gestión de contenidos.
- **Docker:** ejecución de los servicios mediante contenedores.
- **Docker Compose:** configuración y administración de los servicios.
- **MariaDB 11.4:** sistema gestor de bases de datos.
- **PHP:** desarrollo de las plantillas del tema.
- **HTML5 y CSS3:** estructura y diseño de la web.
- **JavaScript:** funcionalidades interactivas.
- **Leaflet:** biblioteca para mostrar mapas.
- **OpenStreetMap:** cartografía utilizada en los mapas.
- **Git y GitHub:** control de versiones.

## 3. Arquitectura del proyecto

La aplicación utiliza dos servicios principales:

| Servicio | Función |
|---|---|
| WordPress | Ejecuta la aplicación web |
| MariaDB | Almacena páginas, contenidos y configuración |

Los servicios se comunican mediante una red interna de Docker.

La base de datos utiliza un volumen persistente para conservar la información aunque se detengan o reinicien los contenedores.

## 4. Funcionalidades

- Página principal personalizada.
- Presentación de lugares turísticos destacados.
- Fichas individuales de cada lugar.
- Información histórica y cultural.
- Mapas interactivos mediante Leaflet.
- Marcadores geolocalizados.
- Cartografía de OpenStreetMap.
- Diseño adaptable a dispositivos móviles.

### Lugares incluidos

**Monumento al Campesino**

Espacio dedicado a la cultura agrícola de Lanzarote y al homenaje de las personas que trabajaron el campo.

**Casa Mayor Guerra**

Edificio histórico de San Bartolomé representativo del patrimonio arquitectónico tradicional de Lanzarote.


## 5. Estructura de directorios

mapping-sanbartolome/
│
├── capturas/
│   ├── docker/
│   ├── home/
│   ├── poi/
│   └── wordpress/
│
├── www/
│   └── html/
│       └── wp-content/
│           └── themes/
│               └── mapping-san-bartolome/
│                   ├── assets/
│                   │   └── js/
│                   │       └── mapping-map.js
│                   ├── functions.php
│                   ├── front-page.php
│                   ├── page.php
│                   └── style.css
│
├── .gitignore
├── compose.yaml
└── README.md


## 6. Instalación y ejecución

### Requisitos previos

- Docker Desktop instalado.
- Docker Compose disponible.
- Git instalado.

### Configuración

1. Clonar el repositorio:

```bash
git clone https://github.com/naira-plz/mapping-sanbartolome.git
cd mapping-sanbartolome
```

2. Crear el archivo `.env` en la raíz del proyecto con las variables de configuración necesarias:

El archivo `.env` contiene las credenciales utilizadas por Docker Compose para configurar WordPress y MariaDB. Este archivo es privado, está excluido del control de versiones mediante `.gitignore` y debe crearse localmente antes de iniciar los contenedores.

```env
MYSQL_ROOT_PASSWORD=tu_contraseña_root
MYSQL_DATABASE=mapping_db
MYSQL_USER=tu_usuario
MYSQL_PASSWORD=tu_contraseña
```

3. Iniciar los servicios:

```bash
docker compose up -d
```

4. Comprobar el estado:

```bash
docker compose ps
```

5. Acceder a WordPress:

```text
http://localhost:8080
```

## 7. Persistencia y copias de seguridad

La base de datos utiliza el volumen Docker `db_data`, que permite conservar la información almacenada en MariaDB.

También se realizan exportaciones de la base de datos en formato SQL para disponer de copias de seguridad.

Las credenciales, los archivos privados y las copias de seguridad no se incluyen en el repositorio público.

## 8. Control de versiones

El proyecto utiliza Git para registrar los cambios realizados durante el desarrollo.

Se emplean commits para documentar las distintas fases de implementación y evolución del portal.

## 9. Autoría

Proyecto académico desarrollado para el ciclo formativo de Grado Medio de Sistemas Microinformáticos y Redes (SMR).

**Proyecto:** Mapping San Bartolomé  
**Ubicación:** San Bartolomé, Lanzarote, Islas Canarias.