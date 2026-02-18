# ⚔️ Tienda World of Warcraft

## 📖 Descripción
Proyecto web de comercio electrónico temático basado en el universo de World of Warcraft. La aplicación permite a los usuarios navegar por un catálogo de expansiones y suscripciones, gestionar un carrito de compras dinámico, guardar productos en favoritos y visualizar la ubicación de la tienda mediante geolocalización.

Este proyecto ha sido desarrollado como parte de la asignatura de **Desarrollo Web en Entorno Cliente (DEW)** [2025-2026].

## ✨ Características Principales
* **Catálogo de Productos:** Visualización de juegos, expansiones y tiempo de juego con precios y valoraciones.
* **Buscador en Tiempo Real:** Barra de búsqueda para filtrar productos instantáneamente.
* **Carrito de Compras:**
    * Barra lateral desplegable.
    * Cálculo automático de totales.
    * Posibilidad de vaciar el carrito o finalizar compra.
* **Gestión de Usuarios:**
    * Login con diferenciación de roles (Administrador y Usuario normal).
    * Historial de compras ("Tus Compras") con fechas de pedidos.
* **Lista de Deseos:** Sección de "Favoritos" para guardar productos de interés.
* **Geolocalización:** Integración con API de mapas (Leaflet/OpenStreetMap) para mostrar la ubicación del usuario o la tienda.
* **Diseño Responsive:** Interfaz adaptada con temática visual de WoW (colores corporativos, tipografías y estilos).

## 🛠️ Tecnologías Utilizadas
* **Frontend:** HTML5, CSS3, JavaScript.
* **Mapas:** API de Leaflet + OpenStreetMap.
* **Backend:** PHP (para la gestión de sesiones y lógica de servidor).
* **Entorno:** XAMPP / Apache.

## 🔐 Usuarios de Prueba
Para probar la funcionalidad de inicio de sesión, puedes utilizar las siguientes credenciales preconfiguradas:

| Rol | Usuario | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin` | `admin123` |
| **Usuario Normal** | `user` | `user123` |

## ⚙️ Instalación y Despliegue
1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/Eleaazar29/Tienda-World-Of-Warcraft.git](https://github.com/Eleaazar29/Tienda-World-Of-Warcraft.git)
    ```
2.  **Configurar Servidor:**
    * Asegúrate de tener instalado un servidor local como **XAMPP** o **WampServer**.
    * Mueve la carpeta del proyecto a la ruta `htdocs` (en XAMPP) o `www` (en WAMP).
3.  **Ejecutar:**
    * Inicia los servicios de Apache.
    * Abre tu navegador y accede a: `http://localhost/Tienda-World-Of-Warcraft`

---
*Desarrollado por Eleazar - 2025-2026*
