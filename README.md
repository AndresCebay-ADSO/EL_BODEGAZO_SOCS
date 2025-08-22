# SOCS - Sistema Online de Comercialización de Software

![Badge en desarrollo](https://img.shields.io/badge/ESTADO-%20EN%20DESARROLLO-green)
![Licencia](https://img.shields.io/badge/LICENCIA-MIT-blue)

Plataforma de e-commerce especializada en calzado para optimizar procesos comerciales y mejorar la experiencia del usuario.

## 📌 Tabla de Contenidos
- [Hacer al clonar](#hacer-al-clonar)

- [Propósito del Documento](#-propósito-del-documento)
- [Alcance del Software](#-alcance-del-software)
- [Equipo de Desarrollo](#-equipo-de-desarrollo)
- [Tecnologías Utilizadas](#-tecnologías-utilizadas)
- [Funcionalidades Clave](#-funcionalidades-clave)
- [Requisitos](#-requisitos)
- [Instalación](#-instalación)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Licencia](#-licencia)

## 🎯 Propósito del Documento
Guía detallada para comprender el alcance y operatividad del sistema SOCS, facilitando el entendimiento tanto para desarrolladores como usuarios finales.

## 🌐 Alcance del Software
- Plataforma enfocada en comercialización de calzado
- Beneficio para personas de la región
- Alineación con modelo de mercado virtual
- Acceso multiplataforma a productos/servicios

## 👥 Equipo de Desarrollo
| Nombre | Rol |
|--------|-----|
| Andres Stiven Cebay Ceballos | Analista, Diseñador, Programador |
| Linda Katherine Andino Lopez | Analista, Diseñadora, Programadora |
| Cristian Camilo Yasno Quilindo | Analista, Diseñador, Programador |
| Felipe Arturo Quivano Chila | Analista, Diseñador, Programador |
| Oscar Ivan Muchicon Liz | Analista, Diseñador, Programador |

## 💻 Tecnologías Utilizadas
**Frontend:**
- Blade (vistas)
- Tailwind CSS
- JavaScript (mínimo)

**Backend:**
- Laravel (PHP)
- MySQL

**Infraestructura:**
- Content Delivery Network (CDN)

## 🚀 Funcionalidades Clave
### Gestión Integral
- 📦 Inventario (CRUD completo)
- 👥 Clientes (registro, roles, historial)
- 🔔 Notificaciones automáticas
- 🛒 Proceso de pedidos completo
- 📊 Análisis de ventas y reportes

### Experiencia de Usuario
- 💳 Múltiples métodos de pago
- ❤️ Lista de favoritos
- 🔍 Búsqueda avanzada
- 🎨 Personalización de productos

### Seguridad
- 🔒 Encriptación de datos
- 🛡️ Protección de información financiera
- 📜 Gestión de permisos por roles

## 📋 Requisitos
### Funcionales (RF)
1. RF01: Gestión de inventario
2. RF02: Gestión de usuarios/roles
3. RF03: Sistema de notificaciones
4. RF04: Ciclo completo de pedidos
5. RF05: Análisis de ventas
6. RF06: Métodos de pago integrados
7. RF07: Gestión de favoritos
8. RF08: Carrito de compras avanzado

### No Funcionales (RNF)
1. RNF01: Alto rendimiento
2. RNF02: Usabilidad multiplataforma
3. RNF03: Seguridad robusta
4. RNF04: Disponibilidad 24/7
5. RNF05: Mantenibilidad
6. RNF06: Diseño atractivo

## ✅ CASOS DE USO – SOCS-PROJECT

---

### 👥 ACTORES

| Actor         | Descripción                                                   |
|---------------|---------------------------------------------------------------|
| **Cliente**       | Usuario que navega el sitio, se registra y compra productos.  |
| **Administrador** | Gestiona el sistema, usuarios, productos y pedidos.           |

---

### 🧾 CASOS DE USO DEL CLIENTE

#### 1. Registrarse
- **Actor:** Cliente
- **Descripción:** El usuario crea una cuenta en el sistema.
- **Precondición:** No estar autenticado.
- **Flujo principal:**
  1. Accede al formulario de registro.
  2. Ingresa datos personales y de contacto.
  3. Confirma contraseña.
  4. Se crea el usuario en la base de datos.
- **Postcondición:** Usuario registrado y autenticado automáticamente (opcional).

#### 2. Iniciar sesión
- **Actor:** Cliente
- **Descripción:** Accede al sistema mediante su correo y contraseña.
- **Precondición:** Tener una cuenta registrada.
- **Postcondición:** Accede al panel de usuario o tienda.

#### 3. Ver catálogo de productos
- **Actor:** Cliente
- **Descripción:** Consulta productos disponibles con filtros.
- **Incluye:** Ver detalles de producto.
- **Postcondición:** Visualiza descripción, imágenes, precio y tallas.

#### 4. Agregar producto a favoritos
- **Actor:** Cliente
- **Descripción:** Guarda productos para revisarlos luego.
- **Precondición:** Estar autenticado.
- **Postcondición:** Producto guardado en su lista personal.

#### 5. Realizar pedido
- **Actor:** Cliente
- **Descripción:** Selecciona productos y los compra.
- **Precondición:** Estar autenticado y tener productos en el carrito.
- **Flujo principal:**
  1. Agrega productos al carrito.
  2. Revisa el resumen del pedido.
  3. Selecciona dirección y medio de pago.
  4. Confirma pedido.
- **Postcondición:** Pedido registrado y en estado "pendiente".

#### 6. Consultar historial de pedidos
- **Actor:** Cliente
- **Descripción:** Revisa pedidos pasados con sus estados.
- **Incluye:** Ver detalles del pedido.

#### 7. Editar perfil
- **Actor:** Cliente
- **Descripción:** Modifica su información personal.
- **Postcondición:** Cambios guardados exitosamente.

#### 8. Cerrar sesión
- **Actor:** Cliente
- **Descripción:** Finaliza su sesión de usuario.

---

### ⚙️ CASOS DE USO DEL ADMINISTRADOR

#### 9. Iniciar sesión como administrador
- **Actor:** Administrador
- **Descripción:** Accede al panel administrativo.
- **Precondición:** Tener credenciales válidas.

#### 10. Gestionar productos
- **Actor:** Administrador
- **Descripción:** Crea, edita y elimina productos.
- **Flujos incluidos:**
  - Agregar nuevo producto.
  - Editar información (nombre, precio, stock, imagen, talla).
  - Eliminar producto.

#### 11. Gestionar usuarios
- **Actor:** Administrador
- **Descripción:** Visualiza, desactiva o elimina usuarios.
- **Postcondición:** Base de usuarios actualizada.

#### 12. Gestionar pedidos
- **Actor:** Administrador
- **Descripción:** Visualiza pedidos entrantes.
- **Flujos incluidos:**
  - Ver pedidos por estado.
  - Cambiar estado del pedido: pendiente → en proceso → enviado → finalizado/cancelado.

#### 13. Ver reportes de ventas
- **Actor:** Administrador
- **Descripción:** Accede a estadísticas generales del sistema.
- **Opcional:** Exportar reportes en Excel o PDF.

#### 14. Cerrar sesión (Administrador)
- **Actor:** Administrador
- **Descripción:** Finaliza sesión segura del panel administrativo.


## Hacer al clonar
(Recordar tener la base de datos descargada con el mismo nombre)
1. Ingresar en la terminal : copy .env.example .env  y modificar el .env, añadir en app_key: base64:04lvCfjl/6uNeSV4r62X9A2lNYlDhR6OyCClrX7pKIM=
2. revisar que en el archivo .env este session_driver=File (no database, en caso que este database cambiarla.)
3. Crear una rama que lleve el modul/el nombre_de_la_persona
4. Dentro de VS ya con el proyecto abierto, ingresar el comando: ## composer install   Esto es necesario para los que clonamos el proyecto.
5. Ingresar el comando ## php artisan migrate para que las migraciones que ya estaban hechas funcionen.
6. Iniciar el servidor

## ⚙️ Instalación
```bash
# Clonar repositorio
git clone [url-del-repositorio]

# Configurar entorno
cp .env.example .env

# Generar clave
php artisan key:generate

# Ejecutar migraciones
php artisan migrate --seed

# Iniciar servidor
php artisan serve

# Crear rama y cambiarte a ella de inmediato
git checkout -b nombre-de-tu-rama

# Ver las ramas
git branch

# Clonar el repositorio
git clone link_del_repositorio

#Clona una rama especifica
git clone -b rama link_del_repositorio

#Cambia a una rama existente
git checkout nombre-rama

#Agrega todos los archivos
git add .

#Guarda cambios con un mensaje
git commit -m "Mensaje descriptivo"

#Sube la rama al remoto
git push origin feature/nueva

#Descarta cambios en un archivo
git checkout -- archivo.txt

#Muestra el historial de commits.
git log

## 🔄 Sincronizar cambios desde GitHub
Si la rama `master`/`main` ha sido actualizada en GitHub y necesitas actualizar tu repositorio local:

# Descargar últimos cambios remotos
git fetch origin

# Cambiarse a la rama principal
git checkout master  # o git checkout main

# Fusionar cambios remotos con tu rama local
git pull origin master  # o git pull origin main
