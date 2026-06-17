# FincaRaízPro — Instalación e Integraciones

Plataforma inmobiliaria Laravel 12 con integraciones OpenAI, Google Maps, WhatsApp, MercadoPago y Stripe.

## Requisitos
- PHP 8.2+ (recomendado 8.4)
- MySQL 8
- Composer 2
- Extensiones: pdo_mysql, mbstring, curl, openssl, bcmath, intl

## Instalación

```bash
unzip FincaRaizLaravel.zip
cd FincaRaizLaravel
composer install
cp .env.example .env
php artisan key:generate
# crear BD finca_raiz_pro y configurar credenciales en .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Usuarios precargados:
- Admin: `admin@fincaraiz.com` / `112233`
- Agente: `agente@fincaraiz.com` / `112233`

## Variables .env requeridas para integraciones

```env
# OpenAI — Asistente IA + descripciones automáticas
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o-mini

# Google Maps — mapas, geocoding, propiedades cercanas
GOOGLE_MAPS_API_KEY=AIza...

# WhatsApp — botón + API oficial (opcional). El número también se gestiona desde /admin/settings
WHATSAPP_NUMBER=573000000000
WHATSAPP_TOKEN=                 # Token Cloud API (opcional)
WHATSAPP_PHONE_ID=              # Phone Number ID (opcional)

# MercadoPago — destacar propiedades
MP_ACCESS_TOKEN=APP_USR-...
MP_PUBLIC_KEY=APP_USR-...

# Stripe — suscripciones agentes + pagos internacionales
STRIPE_SECRET=sk_live_...
STRIPE_PUBLISHABLE=pk_live_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

## URLs Webhook a registrar
- MercadoPago: `https://TU_DOMINIO/pagos/webhook/mercadopago`
- Stripe:      `https://TU_DOMINIO/pagos/webhook/stripe` (eventos: `checkout.session.completed`, `customer.subscription.deleted`)

## Cambios realizados (resumen técnico)

### Servicios (`app/Services/`)
- `OpenAiService` — chat completions, generación de descripciones, recomendaciones.
- `GeocodingService` — Google Geocoding API.
- `WhatsappService` — link wa.me + envío vía Cloud API.
- `MercadoPagoService` — preferencias de checkout + consulta de pagos.
- `StripeService` — Checkout Sessions (pago único y suscripción) + verificación HMAC de webhooks.

### Controladores nuevos
- `IntegrationsController` — endpoints OpenAI (descripción), geocoding y propiedades cercanas (Haversine).
- `PaymentController` — planes, checkout MP/Stripe, webhooks, historial.
- `Admin/SettingsController` — número y mensaje WhatsApp.

### Modelos nuevos
- `Setting`, `Plan`, `Suscripcion`.

### Migración nueva `2026_01_03_000000_integrations.php`
Tablas: `settings`, `planes`, `suscripciones`. Columnas añadidas a `transacciones` (`proveedor`, `id_usuario`, `meta`) y a `inmuebles` (`destacado_hasta`). Seeds de 2 planes y configuración WhatsApp.

### Vistas nuevas
- `pages/planes.blade.php`, `pages/pago-success/failure/pending.blade.php`, `pages/historial-pagos.blade.php`, `admin/settings.blade.php`.

### Vistas modificadas
- `pages/propiedad.blade.php` — botón WhatsApp + mapa interactivo Google Maps + listado de propiedades cercanas.

### Modelo `Inmueble`
- Hook `saving`: auto-geocodifica `latitud`/`longitud` desde `direccion + ciudad` cuando hay `GOOGLE_MAPS_API_KEY`.

### `ChatIaController`
- Usa OpenAI cuando `OPENAI_API_KEY` está configurada (incluye contexto de catálogo + historial). Fallback a reglas si no.

### Rutas nuevas (`routes/web.php`)
```
GET   /planes
POST  /pagos/mp/destacar
POST  /pagos/stripe/suscribir
GET   /pagos/success | failure | pending
POST  /pagos/webhook/mercadopago     (CSRF exento)
POST  /pagos/webhook/stripe          (CSRF exento, firma verificada)
GET   /mis-pagos
GET   /api/cercanas?lat&lng&radio
GET   /admin/settings
PUT   /admin/settings
POST  /admin/propiedades/{id}/ia-descripcion
POST  /admin/propiedades/{id}/geocode
```

### Seguridad
- CSRF activo en todo el sitio excepto `pagos/webhook/*`.
- Webhook Stripe valida firma HMAC SHA-256 con `STRIPE_WEBHOOK_SECRET`.
- Todas las llamadas a APIs externas registran auditoría en `api_logs`.
- Servicios con `enabled()` para degradar limpiamente sin claves.

### Compatibilidad
- Sin cambios al `style.css`: el diseño negro y dorado se mantiene 100%.
- Funcionalidades previas (créditos, dashboards, panel agente, chat IA) intactas.
