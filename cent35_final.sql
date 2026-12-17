-- Base independiente para la entrega. Datos simulados, sin documentos personales.
CREATE DATABASE IF NOT EXISTS cent35_final CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE cent35_final;
SET NAMES utf8mb4;

CREATE TABLE roles (
    id INT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;
INSERT INTO roles VALUES
    (1,'Alumno'),(2,'Docente'),(3,'Administrador');

CREATE TABLE usuarios (
    ID_USUARIO INT AUTO_INCREMENT PRIMARY KEY,
    USUARIO VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD_HASH VARCHAR(255) NOT NULL,
    TIPO_USUARIO INT NOT NULL,
    FOREIGN KEY (TIPO_USUARIO) REFERENCES roles(id)
) ENGINE=InnoDB;
CREATE TABLE inscripciones (
    ID_INSCRIPCION INT AUTO_INCREMENT PRIMARY KEY,
    NOMBRES VARCHAR(80) NOT NULL,
    APELLIDOS VARCHAR(80) NOT NULL,
    DOMICILIO VARCHAR(80) NOT NULL,
    DNI VARCHAR(20) NOT NULL,
    FECHA_NAC DATETIME NOT NULL,
    CARRERA VARCHAR(80) NOT NULL,
    ID_USUARIO_FK INT NOT NULL UNIQUE,
    CREATED_AT DATETIME NOT NULL,
    PRESENTADA_AT DATETIME NULL,
    UPDATED_AT DATETIME NULL,
    ESTADO INT NOT NULL DEFAULT 0,
    REVISION VARCHAR(10) NULL,
    VERSION_FILA INT UNSIGNED NOT NULL DEFAULT 1,
    CORREGIDA TINYINT NOT NULL DEFAULT 0 CHECK (CORREGIDA IN (0,1)),
    INDEX ix_panel (ESTADO, REVISION, PRESENTADA_AT),
    INDEX ix_carrera (CARRERA),
    FOREIGN KEY (ID_USUARIO_FK) REFERENCES usuarios(ID_USUARIO),
    CHECK (
        (ESTADO=0 AND REVISION IS NULL) OR
        (ESTADO=1 AND PRESENTADA_AT IS NOT NULL AND REVISION IS NOT NULL AND
         REVISION IN ('Pendiente','Observada','Aprobada','Rechazada'))
    )
) ENGINE=InnoDB;
CREATE TABLE documentos (
    ID_DOCUMENTO INT AUTO_INCREMENT PRIMARY KEY,
    NOMBRE VARCHAR(80) NOT NULL,
    RUTA VARCHAR(200) NOT NULL,
    ID_INSCRIPCION_FK INT NOT NULL,
    TIPO ENUM('dni','titulo') NOT NULL,
    UNIQUE (ID_INSCRIPCION_FK, TIPO),
    FOREIGN KEY (ID_INSCRIPCION_FK)
        REFERENCES inscripciones(ID_INSCRIPCION) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comprobantes (
    ID_COMPROBANTE INT AUTO_INCREMENT PRIMARY KEY,
    NOMBRE VARCHAR(50) NOT NULL,
    RUTA VARCHAR(200) NOT NULL,
    ID_INSCRIPCION_FK INT NOT NULL UNIQUE,
    FOREIGN KEY (ID_INSCRIPCION_FK)
        REFERENCES inscripciones(ID_INSCRIPCION) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscripcion INT NOT NULL,
    anterior VARCHAR(10) NOT NULL,
    nuevo VARCHAR(10) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    admin INT NOT NULL,
    motivo VARCHAR(500) NOT NULL DEFAULT '',
    INDEX (inscripcion, fecha, id),
    FOREIGN KEY (inscripcion) REFERENCES inscripciones(ID_INSCRIPCION),
    FOREIGN KEY (admin) REFERENCES usuarios(ID_USUARIO)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario INT NOT NULL,
    inscripcion INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    mensaje VARCHAR(600) NOT NULL,
    estado VARCHAR(10) NOT NULL,
    leida TINYINT NOT NULL DEFAULT 0 CHECK (leida IN (0,1)),
    INDEX (usuario, fecha, id),
    FOREIGN KEY (usuario) REFERENCES usuarios(ID_USUARIO),
    FOREIGN KEY (inscripcion) REFERENCES inscripciones(ID_INSCRIPCION)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SET @hash = '$2y$10$LEhZE48rvdHdIUO8Frwb2OVcYVXyBgLpEXO6FmcYeEckJhH8s2kea';

START TRANSACTION;
INSERT INTO usuarios VALUES (201,'admin1@example.test',@hash,3);
INSERT INTO usuarios VALUES (202,'admin2@example.test',@hash,3);
INSERT INTO usuarios VALUES (203,'docente@example.test',@hash,2);
INSERT INTO usuarios VALUES (105,'eva@example.test',@hash,1);
INSERT INTO usuarios VALUES (101,'ana@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (301,'Ana','Quiroga','Calle de prueba 101','10000101','2001-01-01','Desarrollo de Software',101,'2026-11-25 09:15:00','2026-11-26 09:15:00',1,'Pendiente',2);
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','101/9f5ba7243d350d6b3294705373d3e3dd.pdf',301,'dni');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-301.pdf','101/cd87684d427d2847bd16c8fd0058aca3.pdf',301);
INSERT INTO usuarios VALUES (102,'leo@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (302,'Leo','Ríos','Calle de prueba 102','10000102','2001-01-02','Desarrollo de Software',102,'2026-11-24 10:15:00','2026-11-25 10:15:00',1,'Pendiente',2);
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','102/cb969f3c57496e8e7fde06e6a64029d2.pdf',302,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','102/f23c5553f0f08b2d90f49a27e474df51.pdf',302,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-302.pdf','102/485b76dc47934df531a3fd8dfdee9b68.pdf',302);
INSERT INTO usuarios VALUES (103,'sol@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (303,'Sol','Díaz','Calle de prueba 103','10000103','2001-01-03','Diseño Gráfico',103,'2026-11-23 11:15:00','2026-11-24 11:15:00',1,'Observada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (303,'Pendiente','Observada','2026-11-24 12:15:00',201,'Reemplazá el DNI por una copia donde se vean ambas caras.');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (103,303,'2026-11-24 12:15:00','Inscripción 303. Estado Observada. Reemplazá el DNI por una copia donde se vean ambas caras.','Observada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','103/7ce683c52856e318c902f6a47f585111.pdf',303,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','103/a7feb9b875d0c73e23ba192a8f902bca.pdf',303,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-303.pdf','103/e402571522814b889c6bedea6c7b17e8.pdf',303);
INSERT INTO usuarios VALUES (104,'luz@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (304,'Luz','Soto','Calle de prueba 104','10000104','2001-01-04','Administración de Empresas',104,'2026-11-22 12:15:00','2026-11-23 12:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (304,'Pendiente','Aprobada','2026-11-23 13:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (104,304,'2026-11-23 13:15:00','Inscripción 304. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','104/b0cd80162855360c69f62cd7999b7569.pdf',304,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','104/d3afbef9cefbd44a589370047f0e86cf.pdf',304,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-304.pdf','104/819fa6b3a9d60b84f74fa3292bf601c2.pdf',304);
INSERT INTO usuarios VALUES (106,'alumno106@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (305,'Mateo','Vera','Calle de prueba 106','10000106','2001-01-05','Mantenimiento',106,'2026-10-21 13:15:00','2026-10-22 13:15:00',1,'Rechazada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (305,'Pendiente','Rechazada','2026-10-22 14:15:00',201,'El título presentado no corresponde al nivel solicitado.');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (106,305,'2026-10-22 14:15:00','Inscripción 305. Estado Rechazada. El título presentado no corresponde al nivel solicitado.','Rechazada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','106/ca396aee4337dc6d416f292af0fabce0.pdf',305,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','106/ce861081d73d9d450c92046ef9e124e5.pdf',305,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-305.pdf','106/326f50b865f8f2d59743612e7b51bc0c.pdf',305);
INSERT INTO usuarios VALUES (107,'alumno107@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (306,'Julieta','Acosta','Calle de prueba 107','10000107','2001-01-06','Desarrollo de Software',107,'2026-10-20 14:15:00','2026-10-21 14:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (306,'Pendiente','Aprobada','2026-10-21 15:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (107,306,'2026-10-21 15:15:00','Inscripción 306. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','107/acbece7b16b67085107a890fdea20bcd.pdf',306,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','107/8f10ac4c9d9aaf327ef8eeb2c3f73713.pdf',306,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-306.pdf','107/a482a31438bc49e2a161e381a3d46efa.pdf',306);
INSERT INTO usuarios VALUES (108,'alumno108@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (307,'Tomás','Paz','Calle de prueba 108','10000108','2001-01-07','Diseño Gráfico',108,'2026-10-19 15:15:00','2026-10-20 15:15:00',1,'Pendiente',2);
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','108/623de173dd64dc98732e3fa82c707008.pdf',307,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','108/fa85b2d5279fbabb2f0b2d8e59a81099.pdf',307,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-307.pdf','108/06bb89fdb20f6718b05374c40645dc64.pdf',307);
INSERT INTO usuarios VALUES (109,'alumno109@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (308,'Inés','Silva','Calle de prueba 109','10000109','2001-01-08','Mantenimiento',109,'2026-09-18 16:15:00','2026-09-19 16:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (308,'Pendiente','Aprobada','2026-09-19 17:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (109,308,'2026-09-19 17:15:00','Inscripción 308. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','109/a3843d8ff4cf2ed392336efd3bce94af.pdf',308,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','109/54c3e99087ec682ec71d91b25998a3cc.pdf',308,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-308.pdf','109/ca9f0315533b704ce53f9e9b4da6f6b1.pdf',308);
INSERT INTO usuarios VALUES (110,'alumno110@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (309,'Bruno','Medina','Calle de prueba 110','10000110','2001-01-09','Desarrollo de Software',110,'2026-09-17 17:15:00','2026-09-18 17:15:00',1,'Pendiente',2);
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','110/b72411ab82ca7eede69e92e8c2da8b80.pdf',309,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','110/d49c2b2896214c6a93f4e800200faf21.pdf',309,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-309.pdf','110/40daf1c207931957361380ba55b70aa0.pdf',309);
INSERT INTO usuarios VALUES (111,'alumno111@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (310,'Mía','Torres','Calle de prueba 111','10000111','2001-01-10','Administración de Empresas',111,'2026-08-16 09:15:00','2026-08-17 09:15:00',1,'Observada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (310,'Pendiente','Observada','2026-08-17 10:15:00',201,'Reemplazá el DNI por una copia donde se vean ambas caras.');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (111,310,'2026-08-17 10:15:00','Inscripción 310. Estado Observada. Reemplazá el DNI por una copia donde se vean ambas caras.','Observada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','111/1f51553a0ee3320c119c623bf736aff8.pdf',310,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','111/e846091ade1bcf8d51d490c4ce26993d.pdf',310,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-310.pdf','111/abed4c6efdbf5b2cbc7c64ca67cdcdd4.pdf',310);
INSERT INTO usuarios VALUES (112,'alumno112@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (311,'Renata','López','Calle de prueba 112','10000112','2001-01-11','Desarrollo de Software',112,'2026-08-15 10:15:00','2026-08-16 10:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (311,'Pendiente','Aprobada','2026-08-16 11:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (112,311,'2026-08-16 11:15:00','Inscripción 311. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','112/d097212e65da88c7876cfc97b5f65e30.pdf',311,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','112/abf54cad5bf3c26ef572f90e4eaa8a7a.pdf',311,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-311.pdf','112/ef9074ba888a3d4146b3241508eb8bdd.pdf',311);
INSERT INTO usuarios VALUES (113,'alumno113@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (312,'Felipe','Ruiz','Calle de prueba 113','10000113','2001-01-12','Desarrollo de Software',113,'2026-08-14 11:15:00','2026-08-15 11:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (312,'Pendiente','Aprobada','2026-08-15 12:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (113,312,'2026-08-15 12:15:00','Inscripción 312. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','113/9fbfba04084d404675549417ab94c62a.pdf',312,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','113/7494fe998eb64f2ae9a626a14d59659c.pdf',312,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-312.pdf','113/301479edc2c8aec12a8d2a00a1128462.pdf',312);
INSERT INTO usuarios VALUES (114,'alumno114@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (313,'Sofía','Fernández','Calle de prueba 114','10000114','2001-01-13','Diseño Gráfico',114,'2026-08-13 12:15:00','2026-08-14 12:15:00',1,'Rechazada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (313,'Pendiente','Rechazada','2026-08-14 13:15:00',201,'El título presentado no corresponde al nivel solicitado.');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (114,313,'2026-08-14 13:15:00','Inscripción 313. Estado Rechazada. El título presentado no corresponde al nivel solicitado.','Rechazada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','114/004fdf34fbf94c934c2316e618c765b9.pdf',313,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','114/d2836d56e07207f70833dfbf5b39b273.pdf',313,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-313.pdf','114/0b373d7fff35fc8dac805134d4e0570a.pdf',313);
INSERT INTO usuarios VALUES (115,'alumno115@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (314,'Dante','Ramos','Calle de prueba 115','10000115','2001-01-14','Administración de Empresas',115,'2026-07-12 13:15:00','2026-07-13 13:15:00',1,'Pendiente',2);
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','115/0ca413f74a0949c9e689bbafa434a155.pdf',314,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','115/711ad42160c78b9e3194e2da509841b3.pdf',314,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-314.pdf','115/e45f2555e0d91f5ff0f047af4b5ef2b2.pdf',314);
INSERT INTO usuarios VALUES (116,'alumno116@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (315,'Emilia','López','Calle de prueba 116','10000116','2001-01-15','Diseño Gráfico',116,'2026-07-11 14:15:00','2026-07-12 14:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (315,'Pendiente','Aprobada','2026-07-12 15:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (116,315,'2026-07-12 15:15:00','Inscripción 315. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','116/51935dccd4f961e079df1fc63454dd50.pdf',315,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','116/bf2e5d180221f80b088be54bc5bc2e44.pdf',315,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-315.pdf','116/10c22178fc2f330cec42e27085cef9a6.pdf',315);
INSERT INTO usuarios VALUES (117,'alumno117@example.test',@hash,1);
INSERT INTO inscripciones (ID_INSCRIPCION,NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT,PRESENTADA_AT,ESTADO,REVISION,VERSION_FILA)
VALUES (316,'Nicolás','Vidal','Calle de prueba 117','10000117','2001-01-16','Desarrollo de Software',117,'2026-06-10 15:15:00','2026-06-11 15:15:00',1,'Aprobada',3);
INSERT INTO historial (inscripcion,anterior,nuevo,fecha,admin,motivo) VALUES (316,'Pendiente','Aprobada','2026-06-11 16:15:00',201,'');
INSERT INTO notificaciones (usuario,inscripcion,fecha,mensaje,estado) VALUES (117,316,'2026-06-11 16:15:00','Inscripción 316. Estado Aprobada. ','Aprobada');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('dni.pdf','117/1305b0516ad4c54991ab935c0b7d2b79.pdf',316,'dni');
INSERT INTO documentos (NOMBRE,RUTA,ID_INSCRIPCION_FK,TIPO) VALUES ('titulo.pdf','117/84ed5f3d10c6910336ad408c36e6c348.pdf',316,'titulo');
INSERT INTO comprobantes (NOMBRE,RUTA,ID_INSCRIPCION_FK) VALUES ('constancia-316.pdf','117/a9bb474c910a3862e1b846e9a2134cf7.pdf',316);
COMMIT;
