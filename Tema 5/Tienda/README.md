# 🛒 Tienda

Aplicación web desarrollada con **PHP y MySQL** como proyecto del módulo de Desarrollo Web en Entorno Servidor.

El proyecto consiste en una pequeña tienda que permite gestionar productos y clientes, así como consultar las ventas asociadas a cada producto.

## ✨ Funcionalidades actuales

- 🔐 **Inicio de sesión:** acceso a la aplicación mediante usuario y contraseña.
- 🍪 **Recuérdame:** permite recordar el nombre de usuario durante 30 minutos.
- 🛍️ **Gestión de productos:** consultar e insertar nuevos productos.
- 👥 **Gestión de clientes:** añadir, consultar, modificar y eliminar clientes.
- 📊 **Consulta de ventas:** visualizar las ventas de cada producto, incluyendo el cliente, la cantidad y la fecha.
- 🔒 **Sistema de roles:** actualmente la aplicación cuenta con un usuario administrador. La estructura de roles está preparada para incorporar diferentes niveles de permisos en el futuro.

## 🛠️ Tecnologías utilizadas

- 🐘 PHP
- 🗄️ MySQL
- 🌐 HTML5
- 🎨 CSS3
- 🐳 Docker
- 🐙 Git y GitHub

## 📁 Estructura del proyecto

- `Controladores/`: gestiona las acciones y la lógica de la aplicación.
- `Modelos/`: contiene las clases y las consultas a la base de datos.
- `Vistas/`: contiene las páginas, formularios y elementos visuales.
- `css/`: contiene los estilos de la aplicación.
- `index.php`: punto de entrada y gestión de las rutas.

La aplicación sigue una estructura **MVC (Modelo-Vista-Controlador)**.

## 🚀 Configuración y ejecución

Para ejecutar la aplicación es necesario disponer de un entorno PHP y una base de datos MySQL.

1. Crear la base de datos `Tienda`.
2. Configurar los datos de conexión en `Modelos/config.local.php`.
3. Iniciar el servidor y acceder a la aplicación desde el navegador.

El archivo `config.example.php` sirve como plantilla para configurar la conexión. Las credenciales reales se guardan en `config.local.php`, que no se incluye en el repositorio.

## 🔮 Posibles mejoras futuras

- 🛍️ **Completar la gestión de productos:** incorporar las opciones de editar y eliminar productos.
- 💰 **Completar la gestión de ventas:** permitir insertar, modificar y eliminar ventas.
- 👥 **Ampliar la gestión de usuarios:** incorporar nuevos usuarios con diferentes roles y niveles de permisos.
- 📊 **Mejorar las consultas:** añadir nuevas opciones para consultar y filtrar la información.

## 👩‍💻 Proyecto académico

Proyecto realizado para practicar PHP, programación orientada a objetos, MySQL, arquitectura MVC y desarrollo de aplicaciones web.