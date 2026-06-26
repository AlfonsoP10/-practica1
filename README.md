# Práctica 1 - Autenticación con Laravel Breeze

**Alumno:** Alfonso Pineda Hernandez
**Matrícula:** 231650008
**Fecha de entrega:** 26/06/2026

## Descripción

Sistema de autenticación completo implementado con Laravel Breeze que incluye:
- Registro de usuarios con campo adicional **teléfono** (obligatorio)
- Inicio y cierre de sesión
- Rutas protegidas con middleware `auth`
- Vista personalizada de perfil de usuario

## Tecnologías

- PHP 8.2+
- Laravel 11
- Laravel Breeze
- MySQL
- TailwindCSS
- Blade

## Instalación

```bash
# Clonar el repositorio
git clone https://github.com/tu-usuario/practica1.git
cd practica1

# Instalar dependencias
composer install
npm install

# Configurar el entorno
cp .env.example .env
php artisan key:generate

# Configurar la base de datos en .env (DB_DATABASE=practica9_auth)
# Crear la BD en MySQL y ejecutar migraciones
php artisan migrate

# Compilar assets
npm run dev

# Iniciar el servidor
php artisan serve