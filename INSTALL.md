# FincaRaízPro — Guía de Instalación con XAMPP

Plataforma inmobiliaria Laravel 12 · PHP 8.2+ · MySQL (XAMPP)

---

## Requisitos

| Herramienta | Versión mínima | Descarga |
|---|---|---|
| XAMPP | 8.2.x | https://www.apachefriends.org/download.html |
| Composer | 2.x | https://getcomposer.org |

XAMPP ya incluye PHP 8.2 y MySQL/MariaDB. No instales MySQL por separado.

---

## Instalación en Windows

### 1. Instalar XAMPP
1. Descarga **XAMPP 8.2.x** para Windows desde apachefriends.org.
2. Instala en `C:\xampp` (ruta por defecto).
3. Abre el **XAMPP Control Panel** y haz clic en **Start** para:
   - Apache
   - MySQL

### 2. Agregar PHP al PATH
1. Inicio → "variables de entorno del sistema" → Variables de entorno → `Path` → Editar → Nuevo.
2. Agrega: `C:\xampp\php`
3. Cierra y vuelve a abrir cualquier CMD/PowerShell.
4. Verifica: `php -v` → debe mostrar PHP 8.2.x

### 3. Instalar Composer
Descarga e instala desde https://getcomposer.org/Composer-Setup.exe  
Verifica: `composer --version`

### 4. Crear la base de datos
1. Abre http://localhost/phpmyadmin
2. Clic en **New** → Nombre: `finca_raiz_pro` → Collation: `utf8mb4_unicode_ci` → **Create**

### 5. Copiar y configurar el proyecto
Copia la carpeta `FincaRaiz` a `C:\xampp\htdocs\FincaRaiz`

Abre PowerShell en esa carpeta:

```powershell
cd C:\xampp\htdocs\FincaRaiz
copy .env.example .env
```

El `.env` ya viene configurado para XAMPP (usuario `root`, contraseña vacía, puerto 3306).  
Solo verifica que estas líneas estén así:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finca_raiz_pro
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Instalar dependencias y preparar la app

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 7. Levantar el servidor

```powershell
php artisan serve
```

Abre el navegador en: **http://localhost:8000**

---

## Instalación en macOS (Intel)

Ver el archivo **`README-DESPLIEGUE-MAC.md`** incluido en este proyecto.

---

## Usuarios precargados

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@fincaraiz.com | `admin123` |
| Agente | agente@fincaraiz.com | `112233` |
| Asesor | asesor@fincaraiz.com | `asesor123` |
| Cliente | cliente@fincaraiz.com | `cliente123` |

---

## URLs de acceso

| Sección | URL |
|---|---|
| Sitio público | http://localhost:8000 |
| Login | http://localhost:8000/login |
| Panel Admin | http://localhost:8000/admin |
| Panel Agente | http://localhost:8000/agente |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## APIs REST disponibles

Base URL: `http://localhost:8000`  
Formato de respuesta: JSON  
Herramienta recomendada para probar: **Postman** (https://www.postman.com)

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/inmuebles` | Listar propiedades |
| POST | `/api/inmuebles` | Crear propiedad |
| GET | `/api/inmuebles/{id}` | Ver propiedad |
| PUT | `/api/inmuebles/{id}` | Actualizar propiedad |
| DELETE | `/api/inmuebles/{id}` | Eliminar propiedad |
| GET | `/api/clientes` | Listar clientes |
| POST | `/api/clientes` | Crear cliente |
| GET | `/api/clientes/{id}` | Ver cliente |
| PUT | `/api/clientes/{id}` | Actualizar cliente |
| DELETE | `/api/clientes/{id}` | Eliminar cliente |
| GET | `/api/solicitudes` | Listar solicitudes |
| POST | `/api/solicitudes` | Crear solicitud |
| GET | `/api/solicitudes/{id}` | Ver solicitud |
| PUT | `/api/solicitudes/{id}` | Actualizar solicitud |
| DELETE | `/api/solicitudes/{id}` | Eliminar solicitud |

---

## Variables .env opcionales (integraciones externas)

La app funciona sin estas claves. Actívalas cuando las necesites:

```env
OPENAI_API_KEY=        # Chat IA y descripciones automáticas
GOOGLE_MAPS_API_KEY=   # Mapas y propiedades cercanas
WHATSAPP_TOKEN=        # Envío por WhatsApp Business API
MP_ACCESS_TOKEN=       # MercadoPago
STRIPE_SECRET=         # Stripe
```

---

## Solución de problemas comunes

| Error | Solución |
|---|---|
| `php: command not found` | Agrega `C:\xampp\php` al PATH de Windows |
| `SQLSTATE: Connection refused` | Inicia MySQL desde XAMPP Control Panel |
| `No application encryption key` | Ejecuta `php artisan key:generate` |
| `Permission denied` en storage | `icacls storage /grant Everyone:F /T` (Windows) |
| Imágenes no cargan | Ejecuta `php artisan storage:link` |
| `Target class not found` | Ejecuta `composer install` |
