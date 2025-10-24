# WordPress + WooCommerce - Tienda Online

Sistema de e-commerce basado en WordPress y WooCommerce.

**Nota:** Proyecto portfolio sanitizado. Credenciales y datos son ejemplos ficticios.

## Stack Tecnológico

- WordPress 6.x
- WooCommerce (tienda online)
- PHP 7.4+
- MySQL 5.7+
- Transbank Webpay Plus REST (pasarela de pago Chile)

## Instalación

```bash
# 1. Clonar repositorio
git clone https://github.com/ricardohernandez/cen_tienda.git
cd cen_tienda

# 2. Configurar base de datos
mysql -u root -p
CREATE DATABASE wordpress_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# 3. Configurar wp-config.php con tus credenciales de base de datos

# 4. Importar contenido demo (opcional)
# mysql -u root -p wordpress_demo < database/demo.sql

# 5. Acceder a http://localhost/wordpress
```

## Características

- Tienda online completa con WooCommerce
- Integración con Transbank Webpay Plus
- Sistema de gestión de productos
- Carrito de compras y checkout
- Panel de administración WordPress
- Temas y plugins personalizados

## Credenciales Demo

- **Usuario:** `admin`
- **Contraseña:** Configurar durante instalación

## Plugins Principales

- WooCommerce - Sistema de tienda
- Transbank Webpay Plus REST - Pasarela de pago
- Astra Theme - Tema responsive
- CartFlows - Optimización de checkout
- WPForms - Formularios de contacto
