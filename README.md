# CENT 35 · Portal de inscripciones

**Gustavo Troncoso · Programación III · Tecnicatura Superior en Desarrollo de Software**

El proyecto continúa el sistema del segundo parcial. El alumno puede crear su cuenta, guardar un borrador, enviar la inscripción y descargar la constancia. Administración revisa los datos y adjuntos, pide correcciones y consulta el historial, los gráficos y los reportes. Cada decisión genera un aviso para el alumno.

[Informe técnico](docs/Informe-tecnico.pdf) · [Video con explicaciones en pantalla](docs/Presentacion.mp4) · [Reporte de ejemplo](docs/Reporte-ejemplo.pdf) · [Capturas y pruebas](docs/evidencias/)

![Listado de solicitudes en el panel administrativo](docs/evidencias/03-listado.png)

## Arranque en Mac

1. Descomprimí el ZIP en una carpeta nueva, por ejemplo en Documentos. Conservá la estructura. Dejá el proyecto fuera de htdocs porque solo se debe servir la carpeta `public`.
2. Encendé MySQL o MariaDB. En XAMPP alcanza con iniciar MySQL Database. El servidor web lo inicia el comando del paso 4.
3. La conexión local usa `127.0.0.1`, puerto `3306`, usuario `root` y clave vacía. Si tu conexión es distinta, duplicá `config.ejemplo.php` como `config.local.php` y cambiá solo esos valores. Para MAMP verificá el puerto de MySQL en sus preferencias. No compartas ese archivo.
4. Abrí Terminal en la carpeta que contiene este README. En Finder podés hacer clic derecho sobre la carpeta y elegir **Nueva terminal en la carpeta**. Ejecutá

```bash
bash iniciar.sh
```

5. Abrí **http://127.0.0.1:8080/** y dejá la terminal abierta. Para detener el servidor usá Control + C. Para volver a abrirlo ejecutá el mismo comando. Si el puerto está ocupado usá `PORT=8081 bash iniciar.sh` y abrí el puerto 8081.

El primer arranque importa `cent35_final.sql` en la base independiente **cent35_final**. No requiere importar el SQL del parcial. El instalador conserva las tablas existentes y no migra ni borra la base anterior. Se necesitan permisos locales de creación de base y tablas, lectura y escritura. Para una importación manual usá la opción Importar de phpMyAdmin en una base nueva con ese nombre y luego ejecutá el arranque normal. No importes el SQL dos veces.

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

## Requisitos y ejecución manual

- PHP 8.2 o posterior con mysqli, mysqlnd, mbstring, fileinfo, iconv y zlib. El ensayo automatizado también usa cURL. Probado con PHP 8.2.36 y MariaDB 10.11. Para MySQL usá 8.0.16 o posterior con InnoDB.
- Navegador moderno con JavaScript y permisos de escritura en `uploads/` para el proceso PHP. PDF, JPG y PNG de hasta 5 MB por archivo.
- FPDF 1.86, Chart.js 4.4.9 y la tipografía Manrope están incluidas con sus licencias. No hace falta instalar paquetes de Node o Composer ni conectarse a un CDN.

Si tu terminal usa otro PHP podés indicar el ejecutable con `PHP_BIN=/Applications/XAMPP/xamppfiles/bin/php bash iniciar.sh`. Para revisar la instalación usá `php -v` y `php -m`. También se pueden pasar `DB_HOST`, `DB_PORT`, `DB_USER` y `DB_PASS` por entorno. La configuración local tiene prioridad.

En Windows, o para iniciar manualmente desde la raíz con PHP disponible en la terminal, ejecutá en orden

```sh
php instalar.php
php -d upload_max_filesize=5M -d post_max_size=12M -S 127.0.0.1:8080 -t public
```

Si usás Apache configurá la raíz del sitio en `public/` y los mismos límites de subida. Para una instalación con datos reales habría que quitar las cuentas de demostración, usar un usuario de base con permisos mínimos y configurar HTTPS. El servidor integrado se usa solo para desarrollo local.

## Dónde está cada parte

| Ruta | Función |
|---|---|
| `public/index.php`, `public/js/` y `public/css/` | Acceso, formularios, gestión de solicitudes y gráficos |
| `public/*.php` y `public/usuarios/` | Controladores HTTP, respuestas JSON y descargas |
| `recursos.php` y `validar_sesion.php` | Conexión compartida, sesión de 30 minutos, permisos, CSRF y validaciones |
| `conexionbd/` | CRUD, usuarios, inscripciones, documentos, comprobantes, panel y avisos |
| `uploads/` | Adjuntos por usuario y constancias, fuera de la raíz web |
| `docs/` | Informe, capturas, [comprobante](docs/Comprobante-ejemplo.pdf), reporte y video de 2 min 04 s |

## Pruebas

En una copia de demostración recién instalada, con el servidor activo en 8080, abrí una segunda terminal en el proyecto y ejecutá

```sh
php pruebas/flujo.php --demo
```

Si elegiste 8081, agregá `8081` al final. El ensayo crea una cuenta, una inscripción y dos adjuntos. Requiere que las fichas de Ana y Leo mantengan su estado inicial. Ejecutalo antes del recorrido manual. Los códigos 403, 404, 409 y 422 son esperados en los casos de rechazo. La prueba de transacción fuerza una clave foránea inválida y verifica el estado y el historial tras la reversión. El [registro de ejecución](docs/evidencias/pruebas.txt) muestra cada comprobación.
