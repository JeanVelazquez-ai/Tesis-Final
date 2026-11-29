# Gestión Comunitaria de Riesgos ante Inundaciones

Plataforma web orientada a facilitar la gestión comunitaria de riesgos relacionados con lluvias e inundaciones en un sector de Guayaquil, mediante el registro ciudadano de incidentes y el seguimiento de zonas vulnerables.

## ¿Qué hace el proyecto?

La plataforma tiene como propósito mejorar la organización y comunicación entre los moradores y el líder barrial.

Entre sus funcionalidades previstas se encuentran:

- Página principal con información general del proyecto.
- Inicio de sesión para los perfiles de morador y líder barrial.
- Registro de incidentes relacionados con lluvias e inundaciones.
- Carga de fotografías y ubicación geográfica de los reportes.
- Panel administrativo para revisar y gestionar los reportes.
- Mapa interactivo para visualizar puntos críticos.
- Estadísticas sobre los incidentes registrados.
- Gestión de actividades preventivas comunitarias.

## Estado actual del proyecto

Actualmente se encuentra desarrollada la primera versión visual de la página principal y la interfaz de inicio de sesión.

La autenticación, la base de datos y los módulos administrativos se implementarán en las siguientes etapas del desarrollo.

## Tecnologías utilizadas

- PHP: desarrollo del lado del servidor.
- HTML5: estructura de las páginas.
- CSS3: diseño y presentación visual.
- JavaScript: funcionalidades e interactividad.
- XAMPP: entorno de desarrollo local.
- MySQL: sistema de base de datos previsto para las siguientes etapas.

## ¿Cómo ejecutarlo?

1. Instalar y abrir XAMPP.
2. Iniciar el servicio Apache.
3. Colocar la carpeta `gestion-riesgos` dentro de `htdocs`.
4. Abrir el navegador.
5. Ingresar a:

   `http://localhost/gestion-riesgos/`

No se requiere una base de datos para visualizar la versión actual del proyecto.

## Estructura del proyecto

```
gestion-riesgos/
│
├── css/
│   └── estilos.css
│
├── index.php
├── login.php
├── README.md
├── INSTALL.md
└── .gitignore
```

## Objetivo del proyecto

Desarrollar una plataforma web que permita centralizar los reportes ciudadanos, identificar zonas vulnerables y facilitar la planificación de acciones preventivas frente a posibles inundaciones.

## Autores

Proyecto desarrollado como parte del proceso de titulación de la carrera de Desarrollo de Software.