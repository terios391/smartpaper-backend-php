#  Smartpaper - Sistema de Gestión de Inventario
Desarrollado por **Astropede Team** 

Un sistema de administración de inventario (Backend) robusto, seguro y eficiente construido desde cero para el control de almacén y ventas.

##  Características Principales
* **Dashboard en tiempo real:** Panel de control con cálculo de ingresos y alertas automáticas de stock crítico (menor a 5 unidades).
* **Gestión de Catálogo (CRUD):** Creación, lectura, actualización y eliminación de artículos del almacén.
* **Manejo Seguro de Archivos:** Sistema de subida de imágenes con generación de IDs únicos (evitando sobreescritura) y limpieza automática de archivos huérfanos al borrar o actualizar productos.
* **Blindaje de Formularios:** Prevención de registros e imágenes duplicadas por recargas de página (F5) o doble clic en el frontend.

##  Tecnologías Utilizadas
* **Backend:** PHP 8 (Arquitectura basada en PDO para máxima seguridad contra inyecciones SQL).
* **Base de Datos:** MySQL / MariaDB.
* **Frontend:** HTML5 y CSS3 nativo (Diseño responsivo con Flexbox y CSS Grid).
* **Control de Versiones:** Git & GitHub.