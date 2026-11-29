# Guía de instalación – Gestión Comunitaria de Riesgos

## 1. Descripción

Este documento explica los pasos necesarios para instalar y ejecutar localmente la plataforma web Gestión Comunitaria de Riesgos ante Inundaciones.

La versión actual contiene la página principal y la interfaz de inicio de sesión. La conexión con la base de datos y las funciones de autenticación se desarrollarán en etapas posteriores.

## 2. Requisitos

Para ejecutar el proyecto se necesitan las siguientes herramientas:

- Sistema operativo Windows, Linux o macOS.
- XAMPP instalado.
- Servidor Apache habilitado.
- Navegador web actualizado.
- Editor de código, preferiblemente Visual Studio Code.

## 3. Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| PHP | Desarrollo del servidor |
| HTML5 | Estructura de las páginas |
| CSS3 | Diseño visual |
| JavaScript | Interactividad |
| XAMPP | Entorno de ejecución local |
| MySQL | Base de datos prevista |

## 4. Instalación del proyecto

### Paso 1. Obtener los archivos

Descargar o clonar el repositorio del proyecto desde GitHub.

También se puede copiar directamente la carpeta `gestion-riesgos` al directorio de trabajo de XAMPP.

### Paso 2. Ubicar el proyecto

Colocar la carpeta dentro del directorio `htdocs` de XAMPP.

En Windows, la ruta habitual es:

```
C:\xampp\htdocs\gestion-riesgos
```

### Paso 3. Iniciar Apache

1. Abrir el panel de control de XAMPP.
2. Buscar el servicio Apache.
3. Presionar el botón Start.
4. Esperar a que el servicio aparezca como iniciado.

Para esta versión no es necesario iniciar MySQL.

### Paso 4. Abrir el proyecto

Abrir el navegador e ingresar a la siguiente dirección:

```
http://localhost/gestion-riesgos/
```

La página principal debería mostrarse correctamente.

Para acceder directamente a la interfaz de inicio de sesión:

```
http://localhost/gestion-riesgos/login.php
```

## 5. Configuración de la base de datos

La base de datos todavía no se encuentra implementada en esta versión del proyecto.

Su creación y configuración mediante MySQL se realizarán en una etapa posterior del desarrollo.

Por este motivo, actualmente no se requieren credenciales, importaciones SQL ni configuraciones de conexión.

## 6. Acceso de prueba

Actualmente no existen usuarios registrados ni credenciales de prueba, debido a que el sistema de autenticación todavía no está conectado a una base de datos.

La pantalla de inicio de sesión se encuentra desarrollada únicamente como interfaz visual.

## 7. Estructura de archivos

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

## 8. Consideraciones

- Mantener Apache iniciado mientras se utiliza el proyecto.
- Verificar que la carpeta esté ubicada dentro de `htdocs`.
- Acceder mediante localhost y no abrir los archivos PHP directamente desde el explorador.
- La base de datos y la autenticación se incorporarán durante las siguientes etapas.

## 9. Estado de la instalación

La instalación de la versión inicial se considera completada cuando la página principal y la interfaz de inicio de sesión se visualizan correctamente desde el navegador.

## Estado actual del proyecto

Actualmente, el proyecto cuenta con una página principal y una interfaz de inicio de sesión desarrolladas en PHP y CSS. Estas interfaces corresponden a la primera etapa del prototipo.

La conexión con la base de datos MySQL, el registro de usuarios y la autenticación todavía están pendientes de implementación.

## Próximas implementaciones

- Diseño y creación de la base de datos MySQL.
- Registro y autenticación de usuarios.
- Módulo de reportes ciudadanos.
- Carga de fotografías.
- Mapa interactivo para visualizar incidentes.
- Panel administrativo para el líder barrial.
