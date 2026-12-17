# CENT 35 · Portal de inscripciones

**Gustavo Troncoso · Programación III · Tecnicatura Superior en Desarrollo de Software**

El proyecto continúa el sistema del segundo parcial. El alumno puede crear su cuenta, guardar un borrador, enviar la inscripción y descargar la constancia. Administración revisa los datos y adjuntos, pide correcciones y consulta el historial, los gráficos y los reportes. Cada decisión genera un aviso para el alumno.

[Informe técnico](docs/Informe-tecnico.pdf) · [Video con explicaciones en pantalla](docs/Presentacion.mp4) · [Reporte de ejemplo](docs/Reporte-ejemplo.pdf) · [Capturas y pruebas](docs/evidencias/)

![Listado de solicitudes en el panel administrativo](docs/evidencias/03-listado.png)

## Cómo abrir el proyecto en XAMPP

1. Descomprimí el ZIP y cambiá el nombre de la carpeta a `Parcial-Programacion3`. Copiá la carpeta completa en `htdocs`, incluidos los archivos ocultos `.htaccess`. En Mac podés ir a `/Applications/XAMPP/xamppfiles/htdocs/` desde Finder con **Mayús + Cmd + G**. Tiene que quedar `htdocs/Parcial-Programacion3/index.php`. Si ya tenés una copia del parcial, guardala aparte.
2. Verificá que Apache pueda escribir en `uploads` y sus subcarpetas. En Mac, seleccioná `uploads` en Finder, abrí **Obtener información → Compartir y permisos** y asigná **Leer y escribir** al usuario de Apache (en XAMPP suele ser `daemon`). Aplicá el permiso a los ítems incluidos.
3. Abrí el administrador de XAMPP e iniciá **Apache Web Server** y **MySQL Database**.
4. La primera vez, entrá a [phpMyAdmin](http://localhost/phpmyadmin/). En la pantalla inicial elegí **Importar**, seleccioná `inscripcionesinstitucion.sql` de la carpeta del proyecto y confirmá. El archivo crea la base **cent35_final**, las tablas y las cuentas de prueba. Si ya importaste la versión anterior de esta entrega y tenés `cent35_final` con sus tablas, conservá esa base y los archivos que hayas agregado a `uploads`. La base del parcial queda intacta.
5. Entrá en **[http://localhost/Parcial-Programacion3/](http://localhost/Parcial-Programacion3/)**. Para ver el listado usá `admin1@example.test` y la clave `ClaseP3_26`.

Para volver a usarlo alcanza con iniciar Apache y MySQL y abrir el enlace del paso 5. El nombre de la carpeta y el de la dirección deben coincidir.

## Cuentas de demostración

La clave de las cuentas ficticias es **`ClaseP3_26`**. Es de uso local para la evaluación. El SQL guarda el hash. La contraseña del servidor MySQL se configura por separado.

| Correo | Rol | Qué probar |
|---|---|---|
| admin1@example.test | Administrador | Revisar solicitudes, filtrar, cambiar el estado y descargar el PDF |
| admin2@example.test | Administrador | Probar la misma ficha en una ventana privada |
| eva@example.test | Alumna | Empezar de cero, adjuntar el DNI y el título y confirmar |
| ana@example.test | Alumna | Ficha 301 pendiente, sin título |
| leo@example.test | Alumno | Ficha 302 pendiente con ambos adjuntos |
| sol@example.test | Alumna | Ficha 303 observada, lista para corregir el DNI |
| luz@example.test | Alumna | Ficha 304 aprobada |
| docente@example.test | Docente | Comprobar que este rol no tiene acceso al módulo administrativo |

El registro público crea alumnos. El rol docente se conserva del parcial y no tiene panel en esta versión. Hay otras doce cuentas de alumno con correos desde `alumno106@example.test` hasta `alumno117@example.test` para poblar el listado. Todos los adjuntos de ejemplo son simulados. No uses documentos personales durante la prueba.

## Recorrido corto

- Entrá como administrador y abrí a Ana. Si intentás aprobar, el servidor avisa que falta documentación. Elegí **Observada**, escribí el motivo y guardá.
- Desde una ventana privada entrá como Ana. Leé el aviso, seleccioná **Corregir inscripción**, adjuntá un PDF de ejemplo en Título y enviá la corrección. Los adjuntos que dejes vacíos se conservan.
- En la ficha de administración tocá **Actualizar detalle**. Cambiá a **Pendiente** y, tras revisar los dos archivos, a **Aprobada**. Debajo se ven los tres cambios en orden. En el panel de Ana tocá **Actualizar** para ver sus avisos.
- Para probar concurrencia, abrí la ficha de Leo con los dos administradores en sesiones distintas antes de cambiarla. Guardá desde una y después desde la otra. La segunda recibe un aviso y debe actualizar el detalle.
- En **Estadísticas**, elegí el período, aplicá los filtros y descargá el reporte. El estado, la carrera y la búsqueda también aplican al PDF. La base inicial tiene 16 presentadas y 7 aprobadas entre junio y noviembre de 2026. Las capturas incluyen dos altas adicionales hechas durante las pruebas.

## Configuración local

La conexión en `recursos.php` usa `127.0.0.1`, puerto `3306`, usuario `root` y contraseña vacía. Si en tu equipo los datos son distintos, ajustá `SERVIDOR`, `PUERTO`, `USUARIO` o `PASS` en tu copia. No compartas contraseñas personales.

Se usa Apache 2.4, PHP 8.2 o posterior con mysqli, mysqlnd, mbstring, fileinfo, iconv y zlib, y MySQL o MariaDB con InnoDB. FPDF y Chart.js ya están en `librerias/`. Cada documento puede ser PDF, JPG o PNG de hasta 5 MB.

Los archivos `.htaccess` protegen los adjuntos, el SQL y las carpetas internas. Al pedir `http://localhost/Parcial-Programacion3/inscripcionesinstitucion.sql` Apache debe devolver **403**. Si el navegador descarga el archivo, verificá que se hayan copiado los `.htaccess` y que Apache permita `AllowOverride All` para la carpeta del proyecto antes de subir documentos. Esta entrega usa datos ficticios para una demostración local.

## Dónde está cada parte

| Ruta | Función |
|---|---|
| `index.php`, `js/` y `css/` | Acceso, formularios, gestión de solicitudes y gráficos |
| `*.php` y `usuarios/` | Controladores HTTP, respuestas JSON y descargas |
| `recursos.php` y `validar_sesion.php` | Conexión compartida, sesión de 30 minutos, permisos, CSRF y validaciones |
| `conexionbd/` | CRUD, usuarios, inscripciones, documentos, comprobantes, panel y avisos |
| `uploads/` | Adjuntos y constancias por usuario. Las descargas pasan por `archivo.php` |
| `docs/` | Informe, capturas, [comprobante](docs/Comprobante-ejemplo.pdf), reporte y video de 2 min 04 s |

## Pruebas

El [registro de las 11 pruebas](docs/evidencias/pruebas.txt) corresponde a Apache 2.4, PHP 8.4 y MariaDB 10.11 en Linux. Incluye los rechazos esperados por permisos, documentación incompleta y cambios simultáneos. Para comprobar la transacción se provocó un error de clave foránea y se verificó que tanto la ficha como el historial conservaran sus valores.

El archivo `pruebas/flujo.php` es opcional y se usa solo para desarrollo. En una copia limpia de la base de ejemplo, con Apache y MySQL activos y PHP con cURL, se puede repetir el ensayo con `php pruebas/flujo.php --demo http://localhost/Parcial-Programacion3/`. Crea una cuenta, una inscripción y dos adjuntos de prueba.
