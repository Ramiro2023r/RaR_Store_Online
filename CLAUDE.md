# Catálogo Web Comercial — CLAUDE.md
# Memoria del proyecto — leer al inicio de cada sesión.

---

## Descripción del producto
Plataforma para que pequeños negocios (tiendas de ropa, boticas, ferreterías, restaurantes,
emprendimientos de TikTok/Instagram) muestren productos en internet y reciban pedidos
por WhatsApp o carrito de compras. Tres planes: Básico, Premium y Tienda Online.

---

## Stack tecnológico
- **Backend:** PHP 8.2 + Laravel 12
- **Frontend:** Blade + Bootstrap 5 (CDN) + JavaScript vanilla
- **Base de datos:** MySQL 8
- **Auth:** Manual (AdminMiddleware + LoginRequest), NO Breeze
- **Storage:** Laravel Storage disk `public`
- **Hosting objetivo:** Hosting compartido cPanel / VPS Ubuntu

---

## Estructura de carpetas

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          ← panel admin (13 controllers)
│   │   └── Web/            ← web pública (6 controllers)
│   └── Requests/
│       ├── Admin/          ← 8 FormRequests
│       └── Web/            ← 6 FormRequests
├── Mail/                   ← ContactFormMail
└── Models/                 ← 12 modelos
resources/views/
├── admin/                  ← vistas panel (9 secciones)
├── web/                    ← vistas públicas (5 secciones)
├── layouts/                ← app.blade.php + admin.blade.php
├── emails/                 ← template email contacto
└── vendor/pagination/      ← Bootstrap 5 pagination
routes/web.php              ← ~70 rutas
```

---

## Plan actual del proyecto
```
[x] Fase 1 — Instalación y estructura base
[x] Fase 2 — Migraciones y modelos
[x] Fase 3 — Panel administrador (CRUD)
[x] Fase 4 — Web pública Plan Básico
[x] Fase 5 — Extensiones Plan Premium
[x] Fase 6 — Tienda Online (carrito + pedidos)
```

---

## Lo que incluye cada fase

**Fase 1:** Laravel 12 instalado, layouts Bootstrap 5 CDN, estructura de directorios
**Fase 2:** 13 migrations, 11 modelos con relaciones y scopes
**Fase 3:** CRUDs: Categorías, Productos (con imágenes múltiples), Banners; Dashboard con métricas
**Fase 4:** Home (carousel + categorías + destacados), Catálogo (filtros + paginación), Producto (galería + zoom + WhatsApp), Contacto (info + formulario email)
**Fase 5:** Buscador AJAX, Blog (posts), Testimonios, Roles (admin/editor), Redes sociales, Dashboard avanzado (stock alerts + visitas)
**Fase 6:** Carrito session-based, Checkout (form + IGV configurable + cupones), Admin pedidos (estados + verificar pago), Subida comprobantes Yape/Plin/Transferencia

---

## Convenciones de código
- **Modelos:** singular, PascalCase
- **Controladores:** con sufijo Controller
- **Rutas:** kebab-case
- **Vistas:** snake_case
- **Validaciones:** SIEMPRE en FormRequest, NUNCA en el controlador ✓
- **Imágenes:** store('subcarpeta', 'public'); mostrar con `asset('storage/' . $model->image)`
- **Slug:** auto-generado con `Str::slug()` en boot() del modelo
- **Soft deletes:** NO usar
- **Timestamps:** siempre activados

---

## Modelos clave
- `Category` → hasMany(Product)
- `Product` → belongsTo(Category), hasMany(ProductImage), hasMany(OrderDetail)
- `ProductImage` → belongsTo(Product)
- `Order` → hasMany(OrderDetail), hasOne(Payment), belongsTo(Coupon)
- `OrderDetail` → belongsTo(Order), belongsTo(Product)
- `Payment` → belongsTo(Order)
- `Coupon` → sin relaciones
- `Setting` → key/value store (IGV, etc.)

---

## Estados de pedido
```
pendiente → confirmado → preparando → enviado → entregado
                                                ↘ cancelado
```

## Roles
- `admin` → acceso total (incluye pedidos, banners, blog, testimonios, cupones, usuarios)
- `editor` → solo productos y categorías (no elimina)

---

## Config & settings
- `config/negocio.php` — WhatsApp, dirección, email, horario, redes, SEO
- `config/negocio.php` + BD `settings` — IGV (tasa % + enabled/disabled)
- Admin settings en `/admin/configuracion`

---

## Admin
- Login: `/admin/login`
- Admin de prueba: admin@catalogo.com / Admin123!
- Dashboard: `/admin` — métricas, stock alert, productos más vistos, clics WhatsApp

---

## Errores ya resueltos
<!-- [Fecha] Descripción → Solución -->

---

## Comandos frecuentes
```bash
php artisan serve
php artisan migrate
php artisan migrate:fresh --seed
php artisan route:list --except-vendor
php artisan make:request Admin/NombreRequest
```
