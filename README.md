# 💰 Control de Gastos e Ingresos Personales

Una aplicación web interactiva y segura diseñada para la gestión financiera personal. Permite a los usuarios registrar, clasificar y realizar un seguimiento en tiempo real de sus flujos de caja (ingresos y egresos) mediante una interfaz limpia y moderna.

## 🚀 Características Clave
* **Autenticación Segura:** Sistema de registro e inicio de sesión de usuarios con sesiones activas (`session_start()`).
* **Operaciones CRUD Completas:** Control total (Creación, Lectura, Actualización y Eliminación) sobre transacciones financieras.
* **Base de Datos Relacional:** Arquitectura robusta en MySQL que utiliza llaves foráneas para asociar movimientos a usuarios y categorías específicas de manera íntegra.
* **Interfaz de Usuario (UI) Moderna:** Tarjetas visuales estilizadas con degradados CSS, tablas ejecutivas y diseño enfocado en la usabilidad.

## 🛠️ Tecnologías Utilizadas
* **Backend:** PHP 8 (Programación modular y estructurada).
* **Base de Datos:** MySQL / MariaDB (Relacional).
* **Frontend:** HTML5, CSS3 moderno (Custom Properties, Flexbox).
* **Servidor Local:** XAMPP / Apache.

## 📸 Vista Previa del Sistema

### Panel de Control (Dashboard)
¡Interfaz de bienvenida personalizada y acceso directo a los módulos financieros!
![Dashboard](img/panel_control.png)

### Gestión de Movimientos
Tablas organizadas con formato de moneda y control de acciones (Editar/Borrar).
![Listado de Gastos](img/lista_gastos.png)

## 🗄️ Arquitectura de la Base de Datos
El sistema se rige bajo un modelo relacional que asegura la integridad de los datos en cascada:
* **usuarios** (id, nombre, correo, password)
* **categorias** (id, nombre)
* **movimientos** (id, descripcion, monto, fecha, tipo, categoria_id, usuario_id) -> *Garantiza que cada usuario solo visualice y altere sus propios registros.*

## 🔧 Instalación Local

1. Clona este repositorio en tu carpeta de servidor local (Ej: `C:/xampp/htdocs/`).
   ```bash
   git clone [https://github.com/tu-usuario/gestion_gastos.git](https://github.com/tu-usuario/gestion_gastos.git)