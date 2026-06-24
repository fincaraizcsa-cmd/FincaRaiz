# FincaRaízPro — Guía de Despliegue en macOS Monterey

> **Proyecto:** Laravel 12 · PHP 8.2+ · MySQL/MariaDB  
> **Sistema destino:** macOS Monterey (12.x)  
> **Tiempo estimado:** 30–45 minutos

---

## ⚠️ ANTES DE EMPEZAR: Intel vs. Apple Silicon

Abre la **Apple menu → About This Mac** y revisa el procesador:

| Procesador | Recomendación |
|---|---|
| Intel Core i5/i7/i9 | ✅ Usa XAMPP for macOS (guía A abajo) |
| Apple M1 / M2 / M3 | ⚠️ XAMPP corre vía Rosetta 2 y puede fallar. Usa **Laravel Herd** (guía B abajo) |

---

## GUÍA A — Mac Intel: XAMPP

### 1. Instalar XAMPP

1. Descarga **XAMPP 8.2.x** para macOS desde:  
   `https://www.apachefriends.org/download.html`  
   → Elige la versión **8.2.x** (la que dice "PHP 8.2").

2. Abre el `.dmg` descargado y arrastra XAMPP a `/Applications`.

3. Abre la app: **Applications → XAMPP → manager-osx.app**

4. En la pestaña **Manage Servers** inicia:
   - ✅ **MySQL Database** (Apache es opcional, no se necesita)

5. Verifica que MySQL corre en el puerto **3306**.

### 2. Agregar el PHP de XAMPP al PATH

Abre Terminal y ejecuta:

```bash
# Para zsh (macOS Monterey usa zsh por defecto)
echo 'export PATH="/Applications/XAMPP/xamppfiles/bin:$PATH"' >> ~/.zshrc
source ~/.zshrc

# Verifica:
php -v
# Debe mostrar: PHP 8.2.x
```

### 3. Instalar Composer

```bash
# Verifica si ya está instalado:
composer --version

# Si no está, instálalo:
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer
```

---

## GUÍA B — Mac Apple Silicon (M1/M2/M3): Laravel Herd

Laravel Herd es nativo para Apple Silicon y no requiere Rosetta.

1. Descarga desde: `https://herd.laravel.com`
2. Instala y ábrelo — incluye PHP 8.2+ y MySQL automáticamente.
3. Herd gestiona PHP en el PATH automáticamente. Verifica:
   ```bash
   php -v   # PHP 8.2.x
   mysql --version
   ```
4. Para la base de datos usa **TablePlus** (incluido en Herd) o phpMyAdmin via Herd.
5. **Salta los pasos 2 y 3** de la Guía A; continúa desde el paso 4 de abajo.

---

## 4. Copiar el proyecto al Mac

### Qué copiar ✅
- Todo el contenido de la carpeta `FincaRaiz/`
- Incluye `vendor/` si quieres evitar reinstalar dependencias

### Qué NO copiar ❌
| Carpeta/Archivo | Por qué |
|---|---|
| `node_modules/` | No tiene `package.json`; es residuo, no se necesita |
| `.env` | Tiene credenciales de la máquina de origen; se crea nuevo |
| `public/storage` | Es un symlink; se regenera con `storage:link` |

### Opciones para transferir el proyecto
```
Opción 1 — USB/Pendrive: Copia la carpeta FincaRaiz al pendrive.
Opción 2 — Compartir en red (mismo WiFi):
  En Windows: clic derecho carpeta → Propiedades → Compartir
  En Mac: Finder → Go → Connect to Server → smb://IP_WINDOWS
Opción 3 — ZIP + AirDrop o correo:
  zip -r FincaRaiz.zip FincaRaiz/ --exclude "FincaRaiz/.env"
```

Coloca el proyecto en una ruta sin espacios. Recomendado:
```
/Users/TU_USUARIO/Projects/FincaRaiz
```

---

## 5. Exportar la base de datos (desde Windows)

En Windows, **con MySQL/XAMPP corriendo**, abre phpMyAdmin (`http://localhost/phpmyadmin`):

1. Clic en la base de datos `finca_raiz_pro` (columna izquierda).
2. Pestaña **Export** → Format: **SQL** → clic **Go**.
3. Guarda el archivo `finca_raiz_pro.sql` y llévalo al Mac junto con el proyecto.

> **Alternativa con mysqldump** (desde Windows CMD con XAMPP corriendo):
> ```cmd
> C:\xampp\mysql\bin\mysqldump -u root finca_raiz_pro > finca_raiz_pro.sql
> ```

---

## 6. Crear la base de datos en el Mac

### Con XAMPP (Guía A):
1. Abre `http://localhost/phpmyadmin` en el navegador.
2. Clic **New** (columna izquierda).
3. Nombre: `finca_raiz_pro` | Collation: `utf8mb4_unicode_ci` → **Create**.
4. Selecciona la BD recién creada → pestaña **Import** → elige `finca_raiz_pro.sql` → **Go**.

### Con Laravel Herd (Guía B):
```bash
# Desde Terminal, con MySQL de Herd corriendo:
mysql -u root -e "CREATE DATABASE finca_raiz_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root finca_raiz_pro < /ruta/a/finca_raiz_pro.sql
```

> **Alternativa sin exportar (migraciones desde cero):** Si no llevas el `.sql`,
> corre `php artisan migrate --seed` en el paso 8 y se genera la BD completa con datos de ejemplo.

---

## 7. Configurar el .env

Dentro de la carpeta del proyecto:

```bash
cd /Users/TU_USUARIO/Projects/FincaRaiz

# Crea .env desde la plantilla:
cp .env.example .env
```

Abre `.env` con cualquier editor y ajusta estas líneas:

```env
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finca_raiz_pro
DB_USERNAME=root
DB_PASSWORD=
```

Las variables de integraciones externas (OpenAI, Google Maps, WhatsApp, MercadoPago, Stripe)
son **opcionales** para la presentación local. El sistema funciona sin ellas en modo degradado.

---

## 8. Instalar dependencias y preparar la app

```bash
cd /Users/TU_USUARIO/Projects/FincaRaiz

# Instala dependencias PHP (necesario aunque copies vendor/ — las rutas cambian)
composer install --no-dev --optimize-autoloader

# Genera la clave de cifrado de la app
php artisan key:generate

# Crea el enlace de almacenamiento (imágenes subidas)
php artisan storage:link

# SOLO si NO importaste el .sql — crea tablas y datos de ejemplo:
# php artisan migrate --seed
```

---

## 9. Levantar el servidor

```bash
php artisan serve
```

La app queda disponible en: **`http://localhost:8000`**

---

## 10. URLs de acceso

| Sección | URL |
|---|---|
| Sitio público | `http://localhost:8000` |
| Login | `http://localhost:8000/login` |
| Panel Admin | `http://localhost:8000/admin` |
| Panel Agente | `http://localhost:8000/agente` |
| phpMyAdmin | `http://localhost/phpmyadmin` |

---

## 11. Credenciales de usuarios (cargadas por el seeder)

> ⚠️ El README original indica contraseña `112233` para admin, pero el seeder usa `admin123`.
> Usa las de esta tabla — son las correctas.

| Rol | Correo | Contraseña |
|---|---|---|
| **Administrador** | admin@fincaraiz.com | `admin123` |
| **Agente** | agente@fincaraiz.com | `112233` |
| **Asesor** | asesor@fincaraiz.com | `asesor123` |
| **Cliente** | cliente@fincaraiz.com | `cliente123` |

---

## 12. APIs REST disponibles

No existe una página visual tipo Swagger integrada. Las APIs se prueban con **Postman** o **curl**.

Base URL: `http://localhost:8000`

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/inmuebles` | Listar propiedades (acepta filtros) |
| POST | `/api/inmuebles` | Crear propiedad |
| GET | `/api/inmuebles/{id}` | Ver una propiedad |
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
| GET | `/api/propiedades` | Listado público (JSON para JavaScript) |
| GET | `/api/cercanas?lat=X&lng=Y&radio=Z` | Propiedades cercanas por coordenadas |

### Ejemplo rápido con curl:
```bash
# Listar inmuebles
curl http://localhost:8000/api/inmuebles

# Ver inmueble específico
curl http://localhost:8000/api/inmuebles/1
```

---

## Solución de problemas comunes

| Error | Solución |
|---|---|
| `php: command not found` | Agrega XAMPP/Herd al PATH (paso 2) |
| `SQLSTATE: Connection refused` | Verifica que MySQL está iniciado en XAMPP/Herd |
| `No application encryption key` | Corre `php artisan key:generate` |
| `Permission denied` en storage/ | `chmod -R 775 storage bootstrap/cache` |
| `Target class not found` | Corre `composer install` |
| Imágenes no cargan | Corre `php artisan storage:link` |
