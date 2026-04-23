# Sistema de Gestión de Biblioteca (API REST)

Este proyecto es una API RESTful desarrollada con **Laravel 11** para gestionar los procesos de una biblioteca. Incluye el manejo de libros, autores, categorías y préstamos, integrando validaciones de datos y relaciones de base de datos.

## 🚀 Características

- **Arquitectura:** API RESTful.
    
- **Seguridad:** Autenticación mediante JWT (JSON Web Tokens).
    
- **Validaciones:** Control de integridad de datos y existencia de registros.
    
- **Base de Datos:** MySQL con migraciones estructuradas.
    

## 🛠️ Requisitos Técnicos

- PHP 8.2 o superior.
    
- Composer.
    
- Servidor MySQL.
    

## 📦 Instalación y Configuración

1. **Clonar el repositorio:**
    
    ```
    git clone <url-de-tu-repositorio>
    cd instructoria-base
    ```
    
2. **Instalar dependencias de PHP:**
    
    ```
    composer install
    ```
    
3. **Configurar el entorno:**
    
    - Copiar el archivo de ejemplo: `cp .env.example .env`
        
    - Configurar las credenciales de base de datos en el archivo `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
        
4. **Generar llaves de seguridad:**
    
    ```
    php artisan key:generate
    php artisan jwt:secret
    ```
    
5. **Ejecutar migraciones:**
    
    ```
    php artisan migrate:fresh
    ```
    
6. **Iniciar el servidor local:**
    
    ```
    php artisan serve
    ```
    

## 📋 Documentación de la API

### Categorías

- `GET /api/categorias` - Listar todas las categorías.
    
- `POST /api/categorias` - Crear una categoría (Requiere: `nombre`).
    

### Autores

- `GET /api/autores` - Listar todos los autores.
    
- `POST /api/autores` - Crear un autor (Requiere: `nombre`).
    

### Libros

- `GET /api/libros` - Listar todos los libros.
    
- `POST /api/libros` - Crear un libro (Requiere: `titulo`, `categoria_id`).
    
- `GET /api/libros/{id}` - Ver detalle de un libro.
    
- `PUT /api/libros/{id}` - Actualizar información.
    
- `DELETE /api/libros/{id}` - Eliminar registro.
    

### Préstamos

- `POST /api/prestamos` - Registrar un préstamo (Requiere: `user_id`, `fecha_prestamo`).
    

## 🛠️ Tecnologías Utilizadas

- **Laravel Framework**
    
- **Eloquent ORM**
    
- **JWT Auth**
    
- **MySQL**
    

## ✒️ Autor

- **Gerardo** - Desarrollo y configuración de Base de Datos.