README.md 
# LogiCorp - Inventory & Sales Management System

Sistema web desarrollado en Laravel para la gestión de inventario de productos y generación de reportes mensuales de ventas en PDF.

---

## Requisitos del sistema

- PHP 8.2+
- Composer
- MySQL
- Node.js (opcional para assets)
- Laravel 12+

---

## Instalación paso a paso

### 1. Clonar el repositorio
```bash
git clone https://github.com/DavidSib24/LogiCorp_.git

2. Entrar al proyecto
cd LogiCorp_

3. Instalar dependencias de PHP
composer install

4. Instalar dependencias de frontend (opcional)
npm install
npm run dev

5. Configurar archivo .env

Copiar el archivo de ejemplo:

cp .env.example .env

Configurar base de datos:

DB_DATABASE=inventory-system
DB_USERNAME=root
DB_PASSWORD=

6. Generar clave de aplicación
php artisan key:generate

7. Ejecutar migraciones y seeders
php artisan migrate --seed

Esto creará:

Categorías
Productos
Ventas de prueba
8. Ejecutar servidor local
php artisan serve

Acceder en el navegador:

http://127.0.0.1:8000

Módulo de reportes PDF
Ruta: /report/monthly-pdf
Genera reporte de ventas del mes actual
Descarga archivo PDF automáticamente

Funcionalidades
✔ Inventario
CRUD de productos
Relación con categorías
Validaciones backend

✔ Interfaz
AJAX con jQuery
Modales para crear/editar
Sin recarga de página

✔ Reportes
Generación de PDF con DomPDF
Resumen de ventas mensuales
Totales generales