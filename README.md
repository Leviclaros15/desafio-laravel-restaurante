# Restaurante App — Desafío Práctico #03 (Laravel MVC)

Aplicación web desarrollada con **Laravel 9** siguiendo el patrón **MVC**. Gestiona Restaurantes, Categorías, Platillos e Ingredientes con CRUD completo, validaciones, relaciones Eloquent (`hasMany`, `belongsTo`, `belongsToMany`) y vistas Blade con Bootstrap 5.

## Requisitos

- XAMPP con **PHP 8.0+**, MySQL/MariaDB y Apache.
- Composer (incluido como `composer.phar` en la raíz del repo).

## Instalación

```powershell
# 1) Instalar dependencias
C:\xampp\php\php.exe ..\composer.phar install --no-security-blocking

# 2) Copiar variables de entorno y generar key
Copy-Item .env.example .env
C:\xampp\php\php.exe artisan key:generate

# 3) Crear la base de datos (XAMPP debe tener MySQL corriendo)
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS restaurante_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4) Migraciones + datos demo
C:\xampp\php\php.exe artisan migrate:fresh --seed

# 5) Servidor
C:\xampp\php\php.exe artisan serve
```

Abre `http://127.0.0.1:8000`.

## Configuración `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurante_db
DB_USERNAME=root
DB_PASSWORD=
```

## Estructura MVC

- **Modelos Eloquent** (`app/Models/`): `Restaurante`, `Categoria`, `Platillo`, `Ingrediente`.
- **Controladores Resource** (`app/Http/Controllers/`).
- **Form Requests** (`app/Http/Requests/`): validaciones `Store*` y `Update*`.
- **Migraciones** (`database/migrations/`) con FKs, restricciones y timestamps.
- **Vistas Blade** (`resources/views/`) con layout, partials y vistas index/create/edit/show por recurso.

## Diagrama ER (5 tablas)

```
restaurantes (1) ─── (N) platillos (N) ─── (N) ingredientes
                          │                    via ingrediente_platillo (pivot)
                          │
                    (N) categorias (1)
```

| Tabla                 | Relación                                                       |
| --------------------- | -------------------------------------------------------------- |
| `restaurantes`        | `hasMany` platillos                                            |
| `categorias`          | `hasMany` platillos                                            |
| `platillos`           | `belongsTo` restaurante, `belongsTo` categoria, `belongsToMany` ingredientes |
| `ingredientes`        | `belongsToMany` platillos                                      |
| `ingrediente_platillo`| pivot con `cantidad`                                           |

## Rutas principales

| Método | URI                          | Acción          |
|--------|------------------------------|-----------------|
| GET    | `/`                          | Página principal |
| GET    | `/restaurantes`              | Listado          |
| GET    | `/restaurantes/create`       | Form crear       |
| POST   | `/restaurantes`              | Guardar          |
| GET    | `/restaurantes/{id}`         | Detalle          |
| GET    | `/restaurantes/{id}/edit`    | Form editar      |
| PUT    | `/restaurantes/{id}`         | Actualizar       |
| DELETE | `/restaurantes/{id}`         | Eliminar         |

(Idéntico para `categorias`, `platillos`, `ingredientes`).

## Datos demo

`php artisan db:seed` carga 3 restaurantes, 4 categorías, 8 ingredientes y 5 platillos con sus relaciones.

## Cumplimiento de la rúbrica

- ✅ Arquitectura MVC
- ✅ MySQL + migraciones con PK, FK, restricciones y timestamps
- ✅ 5 tablas relacionadas (mínimo 3)
- ✅ Modelos Eloquent con `$fillable` y relaciones `hasMany`, `belongsTo`, `belongsToMany`
- ✅ Uso de Eloquent y Query Builder (`HomeController`, `PlatilloController`)
- ✅ CRUD completo en 4 recursos
- ✅ Validaciones mediante **Form Request**
- ✅ Vistas Blade con layout, listado, create, edit, show y delete
