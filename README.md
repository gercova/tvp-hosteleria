# 🍽️ TPV Hosteleria

Sistema POS (TPV) profesional para restaurantes, bares y cafeterias. Desarrollado con **Laravel 11 + MySQL + Tailwind CSS + Alpine.js**.

Preparado para **VeriFactu** y **TicketBAI**.

---

## ✨ Caracteristicas

- 🏛️ **Multi-salon**: organiza tus mesas en distintos salones (terraza, barra, reservado...)
- 🍽️ **Comandas y mesas**: mapa visual de mesas con estado en tiempo real (libre / ocupada / reservada / cuenta)
- 👨‍🍳 **Vista cocina**: pantalla dedicada para cocina con pedidos pendientes
- 🧾 **Cobro flexible**: efectivo, tarjeta, Bizum, mixto; calculo de cambio automatico
- 💰 **Caja**: apertura, cierre, arqueo, movimientos manuales (entradas/salidas)
- 📦 **Productos y categorias**: con imagenes, codigos de barras, alergenos, stock
- 📊 **Dashboard**: KPIs en vivo, graficos de ventas, top productos, stock bajo
- 📈 **Informes**: ventas por periodo, por metodo de pago, top productos
- 👥 **Usuarios y roles**: admin / gerente / cajero / camarero / cocina
- 🔐 **Login dual**: por email/contrasena o por PIN numerico (tipo TPV)
- ⚙️ **Configuracion completa**: empresa, logo, moneda, separadores, IVA, formato ticket
- 💾 **Backup, Restore y Reset**: copias de seguridad, restauracion y reseteo total del sistema

---

## 🚀 Instalacion

### Requisitos previos

- **PHP 8.2** o superior con las extensiones: `mbstring`, `xml`, `mysql`, `gd`, `zip`, `fileinfo`
- **Composer** 2.x
- **MySQL** 5.7+ o MariaDB 10.3+
- **Node.js** 18+ con npm

### Paso a paso

1. **Instalar dependencias PHP:**

   ```bash
   composer install
   ```

2. **Generar clave de aplicacion:**

   ```bash
   php artisan key:generate
   ```

3. **Configurar la base de datos**

   Edita `.env` si necesitas cambiar los valores por defecto (esto coincide con tu configuracion):

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tpv_hosteleria
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Crea la base de datos manualmente en MySQL:

   ```sql
   CREATE DATABASE tpv_hosteleria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Ejecutar migraciones y seeders:**

   ```bash
   php artisan migrate --seed
   ```

   Esto crea las tablas y rellena el sistema con datos demo (~70 comandas distribuidas en los ultimos 7 dias, 10 clientes, 10 proveedores, 10 cajas, etc.) para que el dashboard y los graficos tengan informacion realista desde el primer arranque.

   Si en algun momento quieres regenerar SOLO los datos demo (sin tocar empresa, usuarios, productos, categorias):

   ```bash
   php artisan db:seed --class=DemoDataSeeder
   ```

   O reiniciar todo desde cero:

   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Crear enlace simbolico para archivos publicos:**

   ```bash
   php artisan storage:link
   ```

6. **Instalar dependencias frontend y compilar:**

   ```bash
   npm install
   npm run build
   ```

   Para desarrollo (recarga en vivo):

   ```bash
   npm run dev
   ```

7. **Arrancar el servidor:**

   ```bash
   php artisan serve
   ```

   Abrir <http://localhost:8000>

---

## 🔑 Usuarios de prueba

| Rol         | Email                   | Contrasena    | PIN  |
|-------------|-------------------------|---------------|------|
| Admin       | admin@tpv.local         | admin123      | 1234 |
| Gerente     | gerente@tpv.local       | gerente123    | 2222 |
| Cajero      | cajero@tpv.local        | cajero123     | 3333 |
| Camarero    | camarero@tpv.local      | camarero123   | 4444 |
| Cocina      | cocina@tpv.local        | cocina123     | 5555 |

---

## 🗺️ Mapa de modulos

| Modulo | Ruta | Rol minimo |
|--------|------|------------|
| Dashboard | `/dashboard` | Todos |
| Mapa de mesas | `/mesas` | Camarero+ |
| Cocina | `/cocina` | Cocina+ |
| Comandas (historico) | `/comandas` | Cajero+ |
| Caja | `/caja` | Cajero+ |
| Productos | `/productos` | Camarero+ |
| Categorias | `/categorias` | Camarero+ |
| Informes | `/informes` | Cajero+ |
| Salones | `/salones` | Gerente |
| Usuarios | `/usuarios` | Gerente |
| **Configuracion** | `/configuracion` | Gerente |
| **Backup & Restore** | `/backup` | Gerente |

---

## 🗄️ Esquema de base de datos

- `users` — usuarios y roles con PIN
- `empresa` — datos fiscales, moneda, IVA, configuracion ticket
- `salones`, `mesas` — sala y mesas con posicion XY
- `categorias`, `productos`, `proveedores` — catalogo
- `clientes` — base de clientes
- `comandas`, `comanda_items` — pedidos y lineas
- `cajas`, `movimientos_caja` — arqueo y movimientos
- `movimientos_stock` — historial de stock
- `reservas` — reservas de mesa
- `backups` — historico de copias de seguridad

---

## 💾 Backup, Restore y Reset

El modulo en `/backup` permite:

1. **Crear copia de seguridad manual** — genera un volcado SQL completo en `storage/app/backups/`.
2. **Restaurar desde una copia** existente con un clic.
3. **Restaurar subiendo un archivo .sql** desde tu equipo.
4. **Resetear el sistema** completo (con backup automatico previo) para empezar con una empresa nueva. Requiere confirmacion escrita y contrasena.

---

## 🎨 Personalizacion visual

- Tailwind config en `tailwind.config.js`. Modifica `theme.extend.colors.brand` para cambiar la paleta principal.
- Estilos globales en `resources/css/app.css`.
- Layout principal en `resources/views/layouts/app.blade.php`.
- Sidebar en `resources/views/partials/sidebar.blade.php`.

---

## 🔮 Roadmap sugerido

- Pedidos delivery / recogida con integracion repartidores
- Impresion directa a impresoras termicas (ESC/POS)
- Modulo de reservas con calendario
- App movil para camareros
- Integracion completa con AEAT VeriFactu / TicketBAI
- Multi-establecimiento (cadena de restaurantes)
- Programa de fidelizacion de clientes
- Importacion masiva de productos via Excel

---

## 📜 Licencia

MIT
