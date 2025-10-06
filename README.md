# Pagina_Gainva_v1

Este es el repositorio para la aplicación web "Pagina_Gainva_v1", desarrollada con Laravel y Livewire. La aplicación está diseñada para gestionar operaciones internas, incluyendo control de inventario, procesos de cebado, gestión de petitorios y un robusto sistema de autenticación y autorización de usuarios.

## Características

-   **Gestión de Usuarios:** Registro, login, roles y permisos (utilizando Spatie/laravel-permission).
-   **Inventario:** Gestión de insumos y movimientos de almacén.
-   **Control de Cebado:** Funcionalidad específica para el control de procesos de cebado.
-   **Petitorios:** Sistema para la creación y gestión de peticiones.
-   **Kardex:** Probable módulo para el seguimiento de inventario (basado en el modelo `Karness.php`).
-   **API:** Rutas de API disponibles para la integración con otros servicios.
-   **Livewire:** Interfaz de usuario dinámica y reactiva gracias a Livewire.

## Tecnologías Utilizadas

-   **Backend:** PHP 8.x, Laravel 10.x
-   **Frontend:** Livewire, Blade, Alpine.js, Tailwind CSS, JavaScript
-   **Base de Datos:** MySQL (o similar, configurado vía `.env`)
-   **Contenedorización:** Docker, Docker Compose
-   **Control de Versiones:** Git

## Requisitos del Sistema

-   Docker y Docker Compose instalados.
-   Un navegador web moderno.

## Configuración del Entorno de Desarrollo

Para poner en marcha el proyecto, sigue los siguientes pasos:

1.  **Clonar el Repositorio:**
    ```bash
    git clone <URL_DEL_REPOSITORIO>
    cd Pagina_Gainva_v1/pagina_gainva
    ```

2.  **Configurar Variables de Entorno:**
    Crea un archivo `.env` en la raíz del proyecto copiando el archivo `.env.example`:
    ```bash
    cp .env.example .env
    ```
    Edita el archivo `.env` y configura las variables de entorno necesarias, especialmente las de la base de datos y la clave de la aplicación:
    ```env
    APP_NAME="Pagina_Gainva_v1"
    APP_ENV=local
    APP_KEY=
    APP_DEBUG=true
    APP_URL=http://localhost

    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=root
    DB_PASSWORD=
    ```

3.  **Generar Clave de la Aplicación:**
    ```bash
    php artisan key:generate
    ```

4.  **Iniciar Contenedores Docker:**
    Asegúrate de que Docker Daemon esté corriendo.
    ```bash
    docker-compose up -d --build
    ```

5.  **Instalar Dependencias de Composer:**
    Ejecuta Composer dentro del contenedor de la aplicación:
    ```bash
    docker-compose exec app composer install
    ```

6.  **Ejecutar Migraciones y Seeders:**
    ```bash
    docker-compose exec app php artisan migrate --seed
    ```
    Esto creará las tablas de la base de datos y ejecutará los seeders para poblar con datos iniciales (incluyendo roles y permisos).

7.  **Instalar Dependencias de NPM y Compilar Assets:**
    ```bash
    docker-compose exec app npm install
    docker-compose exec app npm run dev
    ```
    O para producción:
    ```bash
    docker-compose exec app npm run build
    ```

8.  **Acceder a la Aplicación:**
    La aplicación debería estar disponible en `http://localhost`.

## Uso

Una vez que la aplicación esté funcionando, puedes acceder a las diferentes secciones según los roles y permisos asignados a los usuarios.

## Estructura del Proyecto

-   `app/Http/Controllers`: Controladores de la aplicación.
-   `app/Models`: Modelos de Eloquent para interactuar con la base de datos.
-   `app/Livewire`: Componentes Livewire de la aplicación.
-   `app/Services`: Lógica de negocio encapsulada en servicios.
-   `database/migrations`: Migraciones de la base de datos.
-   `database/seeders`: Seeders para poblar la base de datos.
-   `resources/views`: Vistas Blade de la aplicación.
-   `resources/js`: Archivos JavaScript.
-   `resources/css`: Archivos CSS (Tailwind CSS).
-   `routes`: Definiciones de rutas web y API.
-   `config`: Archivos de configuración de Laravel.
-   `public`: Archivos públicos (assets compilados, `index.php`).
-   `Docker-compose.yml`: Configuración de Docker Compose para el entorno de desarrollo.
-   `Dockerfile`: Dockerfile para la aplicación Laravel.

## Contribución

Las contribuciones son bienvenidas. Por favor, abre un "issue" o envía un "pull request" con tus mejoras.

## Licencia

Este proyecto está bajo la licencia MIT. Consulta el archivo `LICENSE.md` para más detalles.
