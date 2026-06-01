# PRD — Catálogo Web Comercial

## 1. Información general

**Nombre del producto:** Catálogo Web Comercial
**Objetivo:** Permitir a pequeños negocios mostrar sus productos en internet y recibir
pedidos mediante WhatsApp o mediante un carrito de compras.
**Stack:** PHP 8.3 + Laravel 12 + Blade + Bootstrap 5 + MySQL 8

---

## 2. Público objetivo

- Tiendas de ropa
- Boticas
- Ferreterías
- Minimarkets
- Restaurantes
- Emprendimientos de TikTok
- Negocios de Facebook e Instagram

---

## 3. Planes del producto

| Plan | Precio sugerido | Descripción |
|------|----------------|-------------|
| Básico | S/ 350 – 600 | Catálogo + botón WhatsApp |
| Premium | S/ 700 – 1,200 | Todo lo básico + buscador, blog, estadísticas |
| Tienda Online | S/ 1,500 – 3,000 | Todo lo premium + carrito, pedidos, pagos |

---

## 4. Plan Básico

### Objetivo
Mostrar productos y generar ventas por WhatsApp.

### Web pública

#### Página principal
- Banner principal
- Logo de la empresa
- Redes sociales
- Información de contacto

#### Catálogo
- Lista de productos
- Imagen principal
- Nombre
- Precio
- Descripción corta
- Filtro por categorías (Ropa, Zapatos, Electrónica, Otros)

#### Página de producto
- Galería de imágenes
- Precio
- Descripción completa
- Botón WhatsApp con mensaje automático:
  ```
  Hola, estoy interesado en:
  Producto: Zapatilla Nike Air
  Precio: S/199
  ```

#### SEO básico
- Meta título por página
- Meta descripción por página

### Panel administrador (Plan Básico)

#### Productos
- Crear
- Editar
- Eliminar

#### Categorías
- Crear
- Editar
- Eliminar

#### Banners
- Crear
- Editar

---

## 5. Plan Premium

Incluye todo el Plan Básico más:

### Web pública

#### Buscador avanzado
- Buscar por nombre
- Buscar por categoría

#### Galería profesional
- Múltiples imágenes por producto
- Zoom al hacer clic

#### Productos destacados
- Sección destacada en la página principal

#### Promociones
- Precio normal tachado
- Precio de oferta destacado
- Ejemplo: S/150 — ~~Antes: S/200~~

#### Redes sociales extendidas
- TikTok
- Facebook
- Instagram
- YouTube

#### Testimonios
- Nombre del cliente
- Comentario
- Calificación (1–5 estrellas)

#### Blog
- Artículos y noticias del negocio

#### Estadísticas básicas
- Productos más vistos
- Productos más consultados por WhatsApp

#### Formulario de contacto
- Nombre
- Correo
- Teléfono
- Mensaje

### Panel administrador (Plan Premium)

#### Dashboard
- Total de productos registrados
- Total de visitas
- Total de consultas WhatsApp

#### Gestión de usuarios
- Rol Administrador (acceso total)
- Rol Editor (crear y editar, sin eliminar ni ver pedidos)

---

## 6. Plan Tienda Online

Incluye todo el Plan Premium más:

### Carrito de compras

#### Acciones del cliente
- Agregar producto al carrito
- Eliminar producto del carrito
- Modificar cantidad

#### Resumen del carrito
- Subtotal por producto
- IGV (18%, opcional y configurable)
- Total general

### Checkout

#### Datos del cliente
- Nombre completo
- Teléfono
- Dirección de entrega
- Correo electrónico

#### Opciones de entrega
- Delivery (a domicilio)
- Recojo en tienda

### Gestión de pedidos

#### Estados del pedido
```
Pendiente → Confirmado → Preparando → Enviado → Entregado
                                              ↘ Cancelado
```

#### Historial
- Lista de pedidos anteriores del cliente
- Estado actual de cada pedido

### Cupones de descuento
- Descuento fijo (S/ X de descuento)
- Descuento porcentual (X% de descuento)

### Inventario
- Stock por producto
- Stock mínimo configurable
- Alertas cuando el stock llega al mínimo

### Métodos de pago (manuales)
- Yape — cliente sube comprobante
- Plin — cliente sube comprobante
- Transferencia bancaria — cliente sube comprobante

### Pasarelas de pago (futuro)
- Mercado Pago
- Izipay
- Culqi

### Panel administrador (Plan Tienda)

#### Dashboard extendido
- Pedidos del día
- Ingresos del mes
- Stock crítico (productos bajo el mínimo)

#### Gestión de pedidos
- Ver todos los pedidos
- Cambiar estado del pedido
- Ver comprobante de pago subido por el cliente
- Marcar pago como verificado

---

## 7. Base de datos completa

### Tabla: users
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| name | varchar | |
| email | varchar unique | |
| password | varchar | |
| role | enum | admin, editor |
| timestamps | | |

### Tabla: categories
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| name | varchar | |
| slug | varchar unique | auto-generado |
| status | enum | active, inactive |
| timestamps | | |

### Tabla: products
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| category_id | bigint FK | → categories.id |
| name | varchar | |
| slug | varchar unique | auto-generado |
| description | text | |
| price | decimal(10,2) | |
| offer_price | decimal(10,2) nullable | null = sin oferta |
| stock | int default 0 | |
| featured | boolean default false | |
| status | enum | active, inactive |
| timestamps | | |

### Tabla: product_images
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| product_id | bigint FK | → products.id |
| image | varchar | ruta relativa en storage |
| timestamps | | |

### Tabla: banners
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| title | varchar | |
| image | varchar | |
| link | varchar nullable | |
| timestamps | | |

### Tabla: testimonials (Plan Premium)
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| name | varchar | |
| comment | text | |
| rating | tinyint | 1 a 5 |
| timestamps | | |

### Tabla: coupons (Plan Tienda)
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| code | varchar unique | |
| type | enum | fixed, percent |
| value | decimal(10,2) | |
| timestamps | | |

### Tabla: orders (Plan Tienda)
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| customer_name | varchar | |
| phone | varchar | |
| email | varchar | |
| address | text | |
| delivery_type | enum | delivery, pickup |
| status | enum | pending, confirmed, preparing, shipped, delivered, cancelled |
| total | decimal(10,2) | |
| timestamps | | |

### Tabla: order_details (Plan Tienda)
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| order_id | bigint FK | → orders.id |
| product_id | bigint FK | → products.id |
| price | decimal(10,2) | precio al momento de la compra |
| quantity | int | |
| subtotal | decimal(10,2) | price × quantity |
| timestamps | | |

### Tabla: payments (Plan Tienda)
| Campo | Tipo | Notas |
|-------|------|-------|
| id | bigint PK | |
| order_id | bigint FK | → orders.id |
| method | enum | yape, plin, transfer |
| receipt_image | varchar | ruta del comprobante subido |
| verified | boolean default false | admin lo marca manualmente |
| timestamps | | |

---

## 8. Arquitectura de la aplicación

```
Laravel App
│
├── /admin/*          (middleware: auth + role:admin)
│   ├── Dashboard
│   ├── Productos      CRUD completo
│   ├── Categorías     CRUD completo
│   ├── Banners        CRUD completo
│   ├── Pedidos        Ver + cambiar estado        [Plan Tienda]
│   ├── Testimonios    CRUD completo               [Plan Premium]
│   ├── Blog           CRUD completo               [Plan Premium]
│   ├── Cupones        CRUD completo               [Plan Tienda]
│   └── Usuarios       CRUD + roles                [Plan Premium]
│
├── /                 (público, sin auth)
│   ├── Inicio         Banner + productos destacados
│   ├── Catálogo       Grid + filtro por categoría
│   ├── Producto       Detalle + galería + botón WhatsApp
│   ├── Contacto       Formulario                  [Plan Premium]
│   ├── Blog           Lista + detalle             [Plan Premium]
│   ├── Carrito        Agregar / editar / eliminar [Plan Tienda]
│   └── Checkout       Datos + pago + confirmación [Plan Tienda]
│
└── API REST           (trabajo futuro)
```

---

## 9. Flujo de venta por WhatsApp (Plan Básico)

```
Cliente navega catálogo
        ↓
Entra a la página del producto
        ↓
Hace clic en "Consultar por WhatsApp"
        ↓
Se abre WhatsApp con mensaje pre-cargado:
"Hola, estoy interesado en:
Producto: {nombre}
Precio: S/{precio}"
        ↓
El negocio responde y cierra la venta manualmente
```

---

## 10. Flujo de venta online (Plan Tienda)

```
Cliente navega catálogo
        ↓
Agrega productos al carrito
        ↓
Va al checkout → ingresa datos
        ↓
Elige método de pago (Yape / Plin / Transferencia)
        ↓
Sube foto del comprobante
        ↓
Pedido queda en estado: Pendiente
        ↓
Admin verifica comprobante → cambia estado a: Confirmado
        ↓
Admin prepara → Enviado → Entregado
```

---

## 11. Decisiones de diseño

- **Sin registro de clientes:** El cliente no crea cuenta. El checkout es como invitado.
- **Pago manual primero:** Las pasarelas (Mercado Pago, Culqi) son trabajo futuro.
- **IGV configurable:** El 18% es opcional, se activa desde el panel admin.
- **Slug automático:** Se genera desde el nombre del producto, no es editable.
- **Imágenes en storage local:** En producción se puede mover a Cloudflare R2 o S3.
- **Un solo admin por ahora:** El sistema de roles es simple (admin / editor).

---

## 12. Criterios de aceptación por plan

### Plan Básico — listo cuando:
- [ ] El catálogo público muestra productos con imagen, nombre y precio
- [ ] El filtro por categoría funciona correctamente
- [ ] La página de producto tiene galería y botón de WhatsApp funcional
- [ ] El admin puede crear, editar y eliminar productos con imágenes
- [ ] Las páginas tienen meta título y meta descripción

### Plan Premium — listo cuando:
- [ ] El buscador filtra por nombre y categoría en tiempo real
- [ ] La galería tiene zoom funcional
- [ ] Los productos con oferta muestran precio tachado
- [ ] Los testimonios se muestran en la página principal
- [ ] El blog tiene lista y detalle de artículos
- [ ] El formulario de contacto envía correo al admin
- [ ] El dashboard muestra visitas y consultas WhatsApp

### Plan Tienda — listo cuando:
- [ ] El cliente puede agregar, editar y eliminar del carrito
- [ ] El checkout captura todos los datos del cliente
- [ ] El cliente puede subir el comprobante de pago
- [ ] El admin puede ver y cambiar el estado de los pedidos
- [ ] Los cupones aplican descuento en el checkout
- [ ] El stock se descuenta automáticamente al confirmar un pedido
- [ ] Las alertas de stock mínimo aparecen en el dashboard
