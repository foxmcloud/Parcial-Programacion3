# Sistema de Inscripción

Este proyecto implementa un sistema de inscripción simple utilizando **PHP**, **MySQL** y **Bootstrap**. Permite gestionar inscripciones.

---

## 🚀 Requisitos
- PHP 7.4+ o superior
- Servidor Apache o Nginx
- MySQL/MariaDB
- Extensión mysqli habilitada
- XAMPP/WAMP/LAMP (opcional)

---

## 📦 Instalación

### 1. **Clonar o descargar el proyecto**
Coloca la carpeta del sistema dentro de:
```
htdocs/  (si usás XAMPP)
www/     (si usás WAMP)
/var/www/html/ (en Linux)
```

### 2. **Importar la Base de Datos**
1. Abrí **phpMyAdmin**.
2. Creá una base de datos llamada:
```
inscripcionesinstitucion
```
3. Importá el archivo SQL incluido en el proyecto:
```
inscripcionesinstitucion.sql
```
Esto creará las tablas necesarias: `usuarios`, `inscripciones`, etc.

---

## 🔐 Usuario de prueba
Podés iniciar sesión con las siguientes credenciales de test:
```
Email: prueba@gmail.com
Contraseña: prueba
```
Esta cuenta permite probar el flujo completo de inscripción.

---

## ⚙️ Configuración de conexión a MySQL
Editá el archivo:
```
recursos.php
```
Asegurate de actualizar usuario, contraseña y host según tu entorno:
```php
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASS', '');
define('BASE', 'inscripcionesinstitucion');
```

## ▶️ Ejecutar el proyecto
1. Levantar Apache y MySQL desde XAMPP/WAMP.
2. Abrir en el navegador:
```
http://localhost/nombre_del_proyecto
```
3. Iniciar sesión con el usuario de prueba.

