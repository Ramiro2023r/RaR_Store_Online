# 📦 Prompts — Catálogo Web Comercial
> **Stack:** Laravel 12 · Bootstrap 5 · MySQL 8 · Blade · PHP 8.3+  
> **Fases:** 6 · **Duración estimada:** ~8 semanas · **Planes:** Básico / Premium / Tienda Online

---

## FASE 1 — Instalación y estructura base
> 🟢 Plan: Básico · ⏱ 3–4 días  
> **Incluye:** Laravel · Bootstrap · Auth · Rutas

---

### PROMPT 1.1 — Crear proyecto Laravel 12

```
Crea un proyecto Laravel 12 con las siguientes configuraciones:

1. Instala Laravel 12 con Composer
2. Configura el archivo .env con:
   - APP_NAME="Catálogo Web Comercial"
   - DB_CONNECTION=mysql, DB_DATABASE=catalogo_web
   - APP_LOCALE=es
3. Instala Bootstrap 5 via CDN (sin npm) en un layout base
4. Crea la carpeta structure:
   resources/views/
   ├── layouts/
   │   ├── app.blade.php (web pública)
   │   └── admin.blade.php (panel admin)
   ├── admin/
   └── web/
5. El layout app.blade.php debe incluir:
   - Navbar con logo, nombre del negocio y menú
   - @yield('content')
   - Footer básico
   - Bootstrap 5 CSS y JS via CDN

Stack: PHP 8.3+, Laravel 12, Blade, Bootstrap 5, MySQL 8
```

---

### PROMPT 1.2 — Configurar Auth para el admin

```
Configura el sistema de autenticación SOLO para el panel admin en Laravel 12:

1. Usa php artisan make:auth o configura manualmente:
   - Rutas de login en /admin/login
   - Controlador AdminAuthController
   - Vista resources/views/admin/auth/login.blade.php
     (formulario con email y password, Bootstrap 5)

2. Crea el middleware AdminMiddleware:
   - Verifica que el usuario tenga role = 'admin'
   - Redirige a /admin/login si no está autenticado

3. Protege todas las rutas /admin/* con este middleware

4. Crea un usuario admin por defecto en DatabaseSeeder:
   - email: admin@catalogo.com
   - password: Admin123!
   - role: admin

5. Configura el guard 'admin' en config/auth.php
   usando la tabla users con campo role

La web pública NO requiere login.
```

---

### PROMPT 1.3 — Estructura de rutas completa

```
Define la estructura de rutas en routes/web.php para el proyecto Catálogo Web Comercial:

// RUTAS WEB PÚBLICA
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/catalogo/{categoria:slug}', [CatalogoController::class, 'categoria'])->name('catalogo.categoria');
Route::get('/producto/{producto:slug}', [ProductoController::class, 'show'])->name('producto.show');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');

// RUTAS PANEL ADMIN (protegidas con middleware AdminMiddleware)
Route::prefix('admin')->middleware('admin')->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    // CRUD Categorías
    Route::resource('categorias', Admin\CategoriaController::class)->names('admin.categorias');
    // CRUD Productos
    Route::resource('productos', Admin\ProductoController::class)->names('admin.productos');
    // CRUD Banners
    Route::resource('banners', Admin\BannerController::class)->names('admin.banners');
    // CRUD Usuarios
    Route::resource('usuarios', Admin\UsuarioController::class)->names('admin.usuarios');
});

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Crea los controladores vacíos con sus métodos correspondientes.
```

---

## FASE 2 — Base de datos y modelos
> 🟢 Plan: Básico · ⏱ 2–3 días  
> **Incluye:** Migrations · Models · Seeders

---

### PROMPT 2.1 — Crear todas las migraciones

```
Crea las siguientes migraciones en Laravel 12 en este orden exacto:

1. create_users_table
   - id, name, email (unique), password, role (enum: admin, editor, default: admin)
   - rememberToken, timestamps

2. create_categories_table
   - id, name, slug (unique), status (boolean, default: true), timestamps

3. create_products_table
   - id, category_id (FK → categories), name, slug (unique)
   - description (text, nullable), price (decimal 10,2)
   - offer_price (decimal 10,2, nullable), stock (integer, default: 0)
   - featured (boolean, default: false), status (boolean, default: true)
   - timestamps

4. create_product_images_table
   - id, product_id (FK → products, cascade delete)
   - image (string), timestamps

5. create_orders_table
   - id, customer_name, phone, email (nullable)
   - address (text), status (enum: pendiente, confirmado, preparando, enviado, entregado, cancelado, default: pendiente)
   - total (decimal 10,2), timestamps

6. create_order_details_table
   - id, order_id (FK → orders, cascade delete)
   - product_id (FK → products), price (decimal 10,2)
   - quantity (integer), subtotal (decimal 10,2), timestamps

7. create_banners_table
   - id, title, image, link (nullable), active (boolean, default: true), timestamps

8. create_testimonials_table
   - id, name, comment (text), rating (tinyint 1-5), active (boolean, default: true), timestamps

9. create_coupons_table
   - id, code (unique), type (enum: porcentaje, monto_fijo)
   - value (decimal 10,2), active (boolean, default: true), timestamps

Ejecuta: php artisan migrate
```

---

### PROMPT 2.2 — Crear modelos con relaciones

```
Crea los siguientes modelos Eloquent en Laravel 12 con todas sus relaciones:

1. User (app/Models/User.php)
   - fillable: name, email, password, role
   - hidden: password, remember_token

2. Category (app/Models/Category.php)
   - fillable: name, slug, status
   - Relación: hasMany(Product::class)
   - Boot: auto-generar slug desde name con Str::slug()

3. Product (app/Models/Product.php)
   - fillable: category_id, name, slug, description, price, offer_price, stock, featured, status
   - Relación: belongsTo(Category::class)
   - Relación: hasMany(ProductImage::class)
   - Scope: scopeFeatured($q) → where featured=true
   - Scope: scopeActive($q) → where status=true
   - Accessor: getMainImageAttribute() → primera imagen o placeholder
   - Boot: auto-generar slug

4. ProductImage (app/Models/ProductImage.php)
   - fillable: product_id, image
   - Relación: belongsTo(Product::class)

5. Order (app/Models/Order.php)
   - fillable: customer_name, phone, email, address, status, total
   - Relación: hasMany(OrderDetail::class)
   - Cast: status como string

6. OrderDetail (app/Models/OrderDetail.php)
   - fillable: order_id, product_id, price, quantity, subtotal
   - Relación: belongsTo(Order::class), belongsTo(Product::class)

7. Banner (app/Models/Banner.php)
   - fillable: title, image, link, active

8. Testimonial (app/Models/Testimonial.php)
   - fillable: name, comment, rating, active

9. Coupon (app/Models/Coupon.php)
   - fillable: code, type, value, active
```

---

### PROMPT 2.3 — Seeders de datos iniciales

```
Crea los siguientes seeders en Laravel 12 para datos de prueba:

1. UserSeeder: Crea usuario admin
   - name: "Administrador", email: "admin@catalogo.com"
   - password: bcrypt("Admin123!"), role: "admin"

2. CategorySeeder: Crea 5 categorías de ejemplo
   - Ropa de Mujer, Ropa de Hombre, Accesorios, Calzado, Ofertas
   - Con slug generado automáticamente y status: true

3. ProductSeeder: Crea 12 productos de prueba
   - 2-3 por categoría, con precio, precio oferta, stock, featured
   - Algunos con featured=true para destacados en inicio

4. BannerSeeder: Crea 3 banners
   - title: "Nueva Colección", "Ofertas Especiales", "Envíos Gratis"
   - image: usa placeholder "https://via.placeholder.com/1200x400"
   - active: true

5. TestimonialSeeder: Crea 4 testimonios con rating entre 4 y 5

6. DatabaseSeeder: Llama todos en orden correcto
   $this->call([UserSeeder::class, CategorySeeder::class,
   ProductSeeder::class, BannerSeeder::class, TestimonialSeeder::class]);

Ejecuta: php artisan db:seed
```

---

## FASE 3 — Panel administrador
> 🟢 Plan: Básico · ⏱ 5–7 días  
> **Incluye:** CRUD productos · categorías · banners

---

### PROMPT 3.1 — Layout admin con sidebar

```
Crea el layout del panel administrador en resources/views/layouts/admin.blade.php:

Estructura visual con Bootstrap 5:
- Sidebar izquierdo fijo (250px) con fondo oscuro (#1a1a2e)
  * Logo/nombre del negocio arriba
  * Menú de navegación con íconos (Bootstrap Icons):
    → Dashboard (bi-speedometer2)
    → Productos (bi-box-seam)
    → Categorías (bi-tags)
    → Banners (bi-images)
    → Pedidos (bi-bag-check) [solo plan Tienda]
    → Usuarios (bi-people)
  * Info del usuario logueado + botón logout abajo

- Área de contenido principal (flex-1)
  * Navbar superior con: título de la página + breadcrumb
  * @yield('content') en contenedor con padding

- Componente de alertas para mensajes flash:
  @if(session('success')) → alert-success
  @if(session('error')) → alert-danger

- Incluir Bootstrap 5 CSS/JS + Bootstrap Icons via CDN
- Diseño responsive: sidebar colapsa en móvil

@section('title') para el <title> de cada página
```

---

### PROMPT 3.2 — CRUD Categorías completo

```
Crea el CRUD completo de Categorías para el panel admin:

CONTROLADOR: app/Http/Controllers/Admin/CategoriaController.php
- index(): lista paginada (10 por página), con búsqueda por nombre
- create(): retorna vista con formulario
- store(): valida (name:required|max:100, status:boolean)
  * Genera slug único con Str::slug + verificación de duplicados
  * Redirige con mensaje de éxito
- edit($id): retorna vista con datos
- update($id): mismas validaciones que store
- destroy($id): elimina si no tiene productos asociados

VISTAS en resources/views/admin/categorias/:
1. index.blade.php: tabla con ID, nombre, slug, productos(count), estado(badge), acciones
   - Botón "Nueva Categoría" arriba a la derecha
   - Input de búsqueda
   - Paginación con links de Bootstrap
   - Confirmación de eliminación con modal Bootstrap

2. create.blade.php / edit.blade.php: formulario con
   - Campo nombre (input text, requerido)
   - Campo slug (generado automáticamente en JS desde el nombre, editable)
   - Toggle de estado activo/inactivo
   - Botones Guardar y Cancelar

JS en la vista: auto-generar slug mientras el usuario escribe el nombre
(función slugify: toLowerCase, reemplazar espacios por -, quitar caracteres especiales)
```

---

### PROMPT 3.3 — CRUD Productos con imágenes múltiples

```
Crea el CRUD completo de Productos para el panel admin con soporte de imágenes múltiples:

CONTROLADOR: app/Http/Controllers/Admin/ProductoController.php
- index(): lista paginada (10/pág), filtrable por categoría y búsqueda
- create(): retorna vista con todas las categorías activas
- store():
  * Validar: name, category_id, price, stock (required)
  * offer_price < price si existe
  * Imágenes: max 5 archivos, jpeg/png/webp, max 2MB cada una
  * Guardar imágenes en storage/app/public/productos/ con Storage::disk('public')
  * Crear registro Product + registros ProductImage
  * Redirige con éxito
- edit/update: misma lógica + permite eliminar imágenes individuales
- destroy: elimina producto + imágenes del storage

VISTAS en resources/views/admin/productos/:
1. index.blade.php: tabla con imagen thumb, nombre, categoría, precio, oferta, stock, estado, acciones
2. create.blade.php / edit.blade.php:
   - Select de categoría
   - Campos: nombre, slug (auto), descripción (textarea), precio, precio oferta
   - Checkbox: Destacado, Activo
   - Campo stock (number)
   - Upload MÚLTIPLE de imágenes con preview en JavaScript (antes de enviar)
   - En edit: mostrar imágenes actuales con botón X para eliminar cada una
   - enctype="multipart/form-data"

Ejecuta: php artisan storage:link
```

---

### PROMPT 3.4 — CRUD Banners + Dashboard básico

```
PARTE A — CRUD Banners (Admin/BannerController.php):
- index(): lista con imagen thumb, título, link, estado
- store/update():
  * Validar: title (required), image (required en create, jpeg/png/webp, max 2MB)
  * Guardar imagen en storage/app/public/banners/
  * Si se sube nueva imagen en update, eliminar la anterior
- destroy(): eliminar banner + imagen del storage

Vista: tabla + formulario con preview de imagen al seleccionar archivo

---

PARTE B — Dashboard básico (Admin/DashboardController.php):
Crea dashboard con las siguientes métricas en tarjetas:
- Total productos activos
- Total categorías
- Total banners activos
- (Si existen tablas) Total pedidos

Vista resources/views/admin/dashboard.blade.php:
- 4 tarjetas de métricas en grid (Bootstrap col-md-3)
  Cada tarjeta: ícono Bootstrap Icons + número grande + label
- Tabla de los últimos 5 productos agregados
- Diseño limpio y profesional con Bootstrap 5
- Título: "Bienvenido, [nombre del admin]"
```

---

## FASE 4 — Web pública (Plan Básico)
> 🟡 Plan: Básico · ⏱ 5–6 días  
> **Incluye:** Catálogo · Producto · WhatsApp · SEO

---

### PROMPT 4.1 — Layout web pública + Navbar

```
Crea el layout de la web pública en resources/views/layouts/app.blade.php:

NAVBAR Bootstrap 5:
- Logo del negocio (imagen configurable desde config o variable)
- Menú de navegación: Inicio | Catálogo | (Blog - solo premium) | Contacto
- Navbar responsive con hamburger en móvil
- Color: blanco con sombra suave, sticky-top
- Incluir meta tags SEO en el <head>:
  <meta name="description" content="@yield('meta_description', 'Catálogo de productos')">
  <meta name="keywords" content="@yield('meta_keywords')">
  <title>@yield('title', config('app.name'))</title>

FOOTER:
- Logo + descripción breve del negocio
- Links rápidos: Inicio, Catálogo, Contacto
- Íconos de redes sociales (FB, IG, TikTok, YouTube) con links configurables
- Número de WhatsApp visible
- Copyright dinámico con año actual

CSS personalizado en public/css/web.css:
- Paleta de colores: primary #2563eb, accent #f59e0b
- Font: Google Fonts (Poppins 400, 500, 600)
- Estilos para cards de productos, badges, botón WhatsApp flotante

Incluye Bootstrap 5 + Bootstrap Icons + Poppins via CDN
```

---

### PROMPT 4.2 — Página de inicio con banners y destacados

```
Crea la página de inicio en HomeController.php y resources/views/web/home.blade.php:

CONTROLADOR (HomeController@index):
- $banners = Banner::where('active', true)->get()
- $categorias = Category::where('status', true)->withCount('products')->get()
- $destacados = Product::active()->featured()->with('images')->take(8)->get()
- Retorna view('web.home', compact(banners, categorias, destacados))

VISTA web/home.blade.php:
Sección 1 — CARRUSEL de banners (Bootstrap Carousel):
- Si hay banners: carrusel automático con flechas y indicators
- Si no hay banners: banner placeholder con gradiente y nombre del negocio

Sección 2 — CATEGORÍAS (grid de íconos):
- Grid Bootstrap 3-4 columnas
- Cada categoría: ícono genérico + nombre + cantidad de productos
- Link a /catalogo?categoria=slug

Sección 3 — PRODUCTOS DESTACADOS:
- Título "Productos Destacados"
- Grid Bootstrap col-md-3 con cards de productos:
  * Imagen principal (o placeholder si no tiene)
  * Badge "OFERTA" si tiene offer_price
  * Nombre del producto
  * Precio (tachado si hay oferta) + precio oferta en verde
  * Botón "Ver producto"
- Si no hay destacados: mensaje amigable

Sección 4 — BOTÓN WhatsApp flotante (posición fixed bottom-right):
- Color verde #25D366, ícono WhatsApp SVG
- Link: https://wa.me/[NUMERO]?text=Hola, me interesa...
```

---

### PROMPT 4.3 — Catálogo con filtros por categoría

```
Crea el catálogo de productos en CatalogoController.php y resources/views/web/catalogo.blade.php:

CONTROLADOR (CatalogoController@index):
- Recibe: ?categoria=slug, ?buscar=texto (solo plan premium, dejar preparado)
- $categorias = Category::where('status', true)->withCount('products')->get()
- $query = Product::active()->with(['category', 'images'])
- Si hay ?categoria: filtrar por categoría
- Paginar: 12 productos por página
- Retornar view con productos, categorías, categoriaActual

VISTA web/catalogo.blade.php:
Sidebar izquierdo (col-md-3):
- Título "Categorías"
- Lista de todas las categorías con count de productos
- Categoría activa resaltada
- Link "Todos los productos"

Contenido principal (col-md-9):
- Breadcrumb: Inicio > Catálogo > [Categoría si aplica]
- Contador: "X productos encontrados"
- Grid col-md-4 de cards de productos:
  * Imagen con aspect-ratio 1:1 (object-fit: cover)
  * Badge "OFERTA" si tiene precio de oferta
  * Badge "DESTACADO" si featured=true
  * Nombre (truncado a 2 líneas con CSS)
  * Precio normal (tachado) + precio oferta O solo precio normal
  * Stock: "Sin stock" si stock=0 (badge rojo)
  * Botón "Ver más" → /producto/slug
- Paginación Bootstrap con links

RESPONSIVE: en móvil el sidebar se convierte en select/dropdown de categorías
```

---

### PROMPT 4.4 — Página de producto + botón WhatsApp

```
Crea la página de detalle del producto en ProductoController.php y resources/views/web/producto/show.blade.php:

CONTROLADOR (ProductoController@show($slug)):
- Busca producto por slug: Product::where('slug', $slug)->with(['category','images'])->firstOrFail()
- $relacionados = Product::active()->where('category_id', $producto->category_id)
  ->where('id', '!=', $producto->id)->take(4)->get()
- Incrementar contador de visitas (campo visits en products, agregar en migración)
- Retornar view('web.producto.show', compact(producto, relacionados))

META SEO dinámico:
@section('title', $producto->name . ' - ' . config('app.name'))
@section('meta_description', Str::limit($producto->description, 155))

VISTA web/producto/show.blade.php:
Sección principal (row Bootstrap):
Columna izquierda (col-md-6):
- Imagen principal grande con click para zoom (Lightbox o modal Bootstrap)
- Thumbnails de imágenes adicionales (clic para cambiar imagen principal)
- JS: al clickear thumbnail → cambiar src de imagen principal

Columna derecha (col-md-6):
- Breadcrumb: Inicio > Catálogo > Categoría > Producto
- Nombre del producto (h1)
- Precio: si tiene oferta → precio tachado + precio oferta grande en color accent
- Descripción completa
- Stock disponible (badge verde/rojo)
- BOTÓN WhatsApp grande:
  "Consultar por WhatsApp"
  Link: wa.me/[NUMERO]?text=Hola! Me interesa el producto: [NOMBRE] - [URL]
- BOTÓN copiar link del producto

Sección productos relacionados:
- "Productos relacionados" + grid col-md-3 de cards simples
```

---

### PROMPT 4.5 — SEO básico + página Contacto

```
PARTE A — SEO básico:
Crea el Helper de SEO en app/Helpers/SeoHelper.php:
- Método static seoTitle($titulo) → "$titulo | NombreNegocio"
- Método static canonical($url) → tag link canonical
- Agrega en layout app.blade.php:
  * <meta property="og:title">
  * <meta property="og:description">
  * <meta property="og:image"> (primera imagen del producto o logo)
  * <meta property="og:url">
  * <link rel="canonical" href="{{ url()->current() }}">
- En rutas del catálogo: agrega ?page=N en canonical solo si page > 1
- En home: structured data JSON-LD básico para el negocio

PARTE B — Página de Contacto:
CONTROLADOR: ContactoController@index + @send
- index(): retorna view con datos del negocio
- send(): solo muestra botón WhatsApp (el formulario es plan Premium)

VISTA resources/views/web/contacto.blade.php:
- Título "Contáctanos"
- Card con datos de contacto:
  * WhatsApp: número con link wa.me/
  * Horario de atención (configurable en config/negocio.php)
  * Dirección (si aplica)
  * Redes sociales con íconos

Crea config/negocio.php con:
- nombre, whatsapp, direccion, email, horario
- redes: facebook, instagram, tiktok, youtube
- seo: descripcion, keywords, logo
```

---

## FASE 5 — Plan Premium (extensiones)
> 🔵 Plan: Premium · ⏱ 6–8 días  
> **Incluye:** Buscador · Blog · Testimonios · Stats · Roles

---

### PROMPT 5.1 — Buscador + Galería con zoom

```
PARTE A — Buscador en tiempo real:
Agrega búsqueda al CatalogoController:
- Si llega ?buscar=texto → filtrar por name LIKE o description LIKE
- Mostrar texto "Resultados para: [búsqueda]" en la vista
- Si no hay resultados: mensaje con sugerencias

En el navbar del layout app.blade.php:
- Input de búsqueda con ícono Bootstrap Icons
- Al escribir y pulsar Enter → GET /catalogo?buscar=texto

Bonus live-search (AJAX):
- En la vista del navbar: input id="search-input"
- Ruta: GET /api/buscar?q=texto → retorna JSON con 5 productos
- Controlador: BuscarController@suggest → Product::active()->where('name','like',"%$q%")->take(5)->get(['id','name','slug','price'])
- JS vanilla: debounce de 300ms, mostrar dropdown con resultados
- Click en resultado → redirige a /producto/slug

PARTE B — Galería profesional con zoom:
En la vista show.blade.php del producto:
- Incluir librería Zoom.js o implementar con CSS transform
- Al hover sobre imagen principal → efecto magnifier
- Las thumbnails deben tener transición suave al cambiar
- Modal de imagen completa al hacer click (Bootstrap Modal)
  con navegación anterior/siguiente entre imágenes del producto
```

---

### PROMPT 5.2 — Blog / Artículos

```
Crea el módulo de Blog completo:

MIGRACIÓN: create_posts_table
- id, title, slug (unique), excerpt (text), content (longText)
- image (nullable), author_id (FK users), status (enum: borrador, publicado)
- published_at (timestamp, nullable), timestamps

MODELO: Post con relación belongsTo(User) como author
- Scope: scopePublished() → where status=publicado AND published_at <= now()
- Boot: auto-slug desde title

CONTROLADOR WEB: Blog\PostController
- index(): Post::published()->paginate(9), retorna view web/blog/index
- show($slug): Post::published()->where('slug',$slug)->firstOrFail()
  Agrega SEO meta tags con excerpt como description

VISTAS:
1. web/blog/index.blade.php:
   - Grid col-md-4 de artículos: imagen, fecha, título, excerpt (100 chars), "Leer más"
   - Paginación

2. web/blog/show.blade.php:
   - Imagen header del artículo
   - Título h1, fecha, autor
   - Contenido completo (prose con tipografía cuidada)
   - Artículos relacionados (últimos 3)

CONTROLADOR ADMIN: Admin\PostController (resource completo)
VISTA admin/posts/index.blade.php: tabla con título, estado, fecha, acciones
VISTA admin/posts/create-edit.blade.php:
   - Input título, slug auto
   - Textarea de contenido (integrar SimpleMDE o EasyMDE via CDN para Markdown)
   - Select estado, datepicker published_at
   - Upload imagen

Agrega la ruta /blog al navbar del layout app.blade.php
```

---

### PROMPT 5.3 — Testimonios + Dashboard Premium con métricas

```
PARTE A — Testimonios y calificaciones en web pública:
Vista resources/views/web/home.blade.php — nueva sección:
- Agrega al HomeController: $testimonios = Testimonial::where('active',true)->take(6)->get()
- Sección "Lo que dicen nuestros clientes":
  * Grid col-md-4 de cards con:
    - Avatar circular con iniciales del nombre (CSS)
    - Nombre del cliente
    - Estrellas ★ según rating (1-5) con color dorado
    - Comentario en cursiva
  * O carrusel Bootstrap si son más de 3

CRUD Admin de Testimonios (Admin/TestimonialController):
- Vista tabla con nombre, rating (estrellas), activo, acciones
- Formulario: nombre, comentario, rating (select 1-5), activo

PARTE B — Dashboard Premium con métricas:
Actualiza DashboardController con estadísticas completas:
- Total ventas del mes actual (suma de orders donde status != cancelado)
- Total pedidos (conteo general y por estado)
- Producto más vendido (JOIN order_details GROUP BY product_id)
- Visitas totales del mes (suma de visits en products)
- Nuevos pedidos pendientes (badge en sidebar)

VISTA admin/dashboard.blade.php Premium:
- Fila superior: 4 tarjetas métricas (ventas mes, pedidos totales, productos, visitantes)
- Gráfico simple con Chart.js (CDN): pedidos por estado (doughnut chart)
- Tabla: últimos 5 pedidos con estado coloreado
- Tabla: productos con más visitas esta semana
```

---

### PROMPT 5.4 — Roles Admin/Editor + Redes sociales

```
PARTE A — Sistema de roles Admin / Editor:
Actualiza el middleware AdminMiddleware:
- Admin: acceso total a todo el panel
- Editor: acceso solo a Productos, Categorías, Blog, Testimonios
- No puede ver: Pedidos, Usuarios, Banners, Dashboard de ventas

Crea middleware EditorMiddleware para rutas sensibles:
- Rutas que requieren rol 'admin': usuarios, banners, pedidos, dashboard completo
- Rutas para ambos roles: productos, categorías, blog, testimonios

En el CRUD de Usuarios (Admin/UsuarioController):
- Solo admin puede crear/editar usuarios
- Formulario: nombre, email, password, role (select: admin, editor)
- Lista con nombre, email, rol (badge), acciones

PARTE B — Integración de redes sociales:
En config/negocio.php ya creado, usa los links de redes en:
1. Footer del layout: íconos FB, IG, TikTok, YouTube con links reales
2. Página de producto: botones compartir en:
   - Facebook: https://www.facebook.com/sharer/sharer.php?u=[URL]
   - WhatsApp: https://wa.me/?text=[NOMBRE]+[URL]
   - Copiar link al portapapeles con botón + feedback visual

3. Panel admin: sección en dashboard con links directos a las redes del negocio

Crea comando artisan para limpiar visitas antiguas:
php artisan make:command LimpiarVisitas (limpia registros > 90 días)
```

---

## FASE 6 — Plan Tienda Online (ecommerce)
> 🔴 Plan: Tienda Online · ⏱ 10–14 días  
> **Incluye:** Carrito · Checkout · Pedidos · Pagos · Cupones · Inventario

---

### PROMPT 6.1 — Carrito de compras con sesión

```
Crea el sistema de carrito de compras usando sesiones de Laravel:

SERVICIO: app/Services/CarritoService.php
- add($productId, $quantity): agrega producto o incrementa cantidad
  * Verificar stock disponible antes de agregar
  * Guardar en session('carrito'): [id => [id, nombre, precio, oferta, imagen, qty, subtotal]]
- remove($productId): elimina producto del carrito
- update($productId, $quantity): actualiza cantidad (verificar stock)
- clear(): vacía el carrito
- getItems(): retorna array de productos en carrito
- getTotal(): suma de subtotales
- getCount(): cantidad total de ítems (para badge en navbar)

CONTROLADOR: CarritoController
- index(): muestra vista del carrito
- add(Request): recibe product_id y quantity, usa CarritoService, retorna JSON
- remove(Request): retorna JSON con nuevo total y count
- update(Request): actualiza cantidad, retorna JSON
- clear(): vacía y redirige

VISTAS:
1. web/carrito/index.blade.php:
   - Tabla con: imagen thumb, nombre, precio unitario, selector cantidad (+/-), subtotal, botón quitar
   - Resumen lateral: subtotal, (descuento si hay cupón), TOTAL
   - Botón "Continuar comprando" → /catalogo
   - Botón "Proceder al pago" → /checkout
   - Si carrito vacío: imagen y mensaje amigable

2. Badge en navbar con count del carrito (actualizable via JS)

JS: Botones +/- en carrito → AJAX a CarritoController@update → actualizar fila y total sin recargar
```

---

### PROMPT 6.2 — Checkout completo + validación de cupones

```
Crea el proceso de checkout en dos pasos:

MIGRACIÓN: agrega campo coupon_code y discount a orders (si no existe)

CONTROLADOR: CheckoutController
- index(): muestra formulario si carrito no está vacío, si está vacío → redirigir
- store(Request): procesa el pedido
  * Validar formulario completo
  * Verificar stock de cada producto en carrito
  * Calcular total con descuento si hay cupón
  * Crear Order + OrderDetails en transacción DB::transaction
  * Reducir stock de cada producto
  * Limpiar carrito
  * Redirigir a página de confirmación con número de pedido

- applyCoupon(Request): valida cupón via AJAX
  * Busca Coupon por code y active=true
  * Calcula descuento: porcentaje o monto fijo
  * Retorna JSON: {valido, descuento, nuevo_total, mensaje}

VISTA web/checkout/index.blade.php:
Columna izquierda — Formulario de datos:
- Sección "Datos personales": nombre completo, teléfono, email (opcional)
- Sección "Entrega": radio button DELIVERY / RECOJO EN TIENDA
  * Si DELIVERY: campos dirección, referencia, distrito
  * Si RECOJO: mostrar dirección de la tienda
- Sección "Pago":
  * Radio: Yape/Plin | Transferencia bancaria
  * Si Yape: mostrar número Yape + QR placeholder
  * Si Transferencia: mostrar datos bancarios
  * Campo: subir comprobante de pago (imagen, max 5MB)
- Campo cupón de descuento + botón Aplicar (AJAX)

Columna derecha — Resumen del pedido:
- Lista de productos con imagen, nombre, qty, subtotal
- Descuento si hay cupón (en verde)
- TOTAL a pagar (grande, destacado)
- Botón "Confirmar Pedido" (submit)
- Indicador de carga al enviar
```

---

### PROMPT 6.3 — Sistema de pedidos con 6 estados

```
Crea el sistema completo de gestión de pedidos:

Los 6 estados del pedido:
pendiente → confirmado → preparando → enviado → entregado → cancelado

ADMIN — OrderController (Admin):
- index(): lista paginada con filtros por estado y búsqueda por nombre/teléfono
  * Tabs o badges con conteo por estado
- show($id): detalle completo del pedido
  * Datos del cliente, tipo de entrega, pago
  * Lista de productos con imagen, precio, cantidad, subtotal
  * Comprobante de pago (imagen clickeable)
  * Timeline visual de estados
  * Select para cambiar estado + botón Actualizar
- updateStatus(Request, $id): cambia estado + envía mensaje WhatsApp automático

VISTA admin/pedidos/index.blade.php:
- Tabla con: #pedido, cliente, teléfono, total, estado(badge coloreado), fecha, acciones
- Los badges de estado tienen colores:
  pendiente=amarillo, confirmado=azul, preparando=naranja, enviado=celeste, entregado=verde, cancelado=rojo
- Filtros: tabs por estado arriba de la tabla

VISTA admin/pedidos/show.blade.php:
- Layout de 2 columnas: datos cliente + resumen de productos
- Timeline visual de los 6 estados (paso actual resaltado)
- Select de estado + botón "Actualizar estado"
- Al confirmar: modal con mensaje de WhatsApp pre-escrito para enviar al cliente:
  "Hola [nombre], tu pedido #[ID] está [ESTADO]. [detalle según estado]"

CLIENTE — Vista de confirmación:
resources/views/web/checkout/confirmacion.blade.php:
- ✅ Número de pedido grande
- Resumen del pedido
- Instrucciones de pago según método elegido
- Botón WhatsApp para consultar estado
```

---

### PROMPT 6.4 — Inventario + Cupones + Historial de pedidos

```
PARTE A — Inventario con alertas de stock:
En el modelo Product agrega:
- Método isLowStock(): stock > 0 && stock <= 5
- Método isOutOfStock(): stock == 0

En el Dashboard admin:
- Widget "Alertas de stock": productos con stock <= 5 (lista con badge naranja)
- Widget "Sin stock": productos con stock == 0 (badge rojo)
- Comando artisan: make:command AlertasStock (loguea productos críticos)

En el CRUD de Productos:
- Input stock con validación min:0
- Badge visual en la lista: Verde(>5) / Naranja(1-5) / Rojo(0)
- Al actualizar estado de pedido a "entregado" → ya se descontó el stock en checkout

PARTE B — Cupones de descuento:
CRUD Admin completo (Admin/CuponController):
- Formulario: código (mayúsculas auto), tipo (porcentaje/monto_fijo), valor, activo
- Lista: código, tipo, valor, activo, usos (campo uses_count en coupons)
- Al aplicar cupón en checkout: incrementar uses_count

PARTE C — Historial de pedidos del cliente:
Ruta: GET /mis-pedidos?telefono=987654321
CONTROLADOR: HistorialController@index
- Busca pedidos por número de teléfono
- Lista los pedidos con estado y fecha
- Al hacer click: muestra detalle con timeline del estado

VISTA web/historial/index.blade.php:
- Si no se proporcionó teléfono: formulario para ingresar teléfono
- Si hay pedidos: lista con estado, fecha, total, link "Ver detalle"
- Si no hay pedidos: mensaje amigable + link al catálogo
```

---

## 📋 Resumen de ejecución por fase

| Fase | Comandos clave |
|------|----------------|
| Fase 1 | `composer create-project laravel/laravel catalogo` |
| Fase 2 | `php artisan migrate` · `php artisan db:seed` |
| Fase 3 | `php artisan storage:link` · `php artisan make:controller Admin/...` |
| Fase 4 | `php artisan route:list` para verificar rutas |
| Fase 5 | `php artisan make:command LimpiarVisitas` |
| Fase 6 | `php artisan make:service CarritoService` |

---

> 💡 **Tip:** Trabaja un prompt a la vez. Prueba cada fase antes de avanzar a la siguiente.  
> 📌 **Orden obligatorio:** Las fases 1–2 son prerequisito de todo lo demás.
