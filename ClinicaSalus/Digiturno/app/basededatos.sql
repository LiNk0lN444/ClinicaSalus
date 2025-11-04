-- ##################################################################################
-- # SCRIPT SQL COMPLETO PARA CLINICA_VITALIS
-- ##################################################################################

-- 1. LIMPIEZA Y CONFIGURACIÓN INICIAL
--------------------------------------------------------------------------------------
DROP DATABASE IF EXISTS Clinica_Salus;
CREATE DATABASE Clinica_Salus;
USE Clinica_Salus;

-- 2. CREACIÓN DE TABLAS (CON RESTRICCIONES DE INTEGRIDAD)
--------------------------------------------------------------------------------------

CREATE TABLE tipoidentificacion (
    cod_tiid INT PRIMARY KEY AUTO_INCREMENT,
    sigla_tiid CHAR(2) NOT NULL UNIQUE,
    nom_tiid VARCHAR(30) NOT NULL
);

CREATE TABLE estado (
    cod_est INT PRIMARY KEY AUTO_INCREMENT,
    nom_est VARCHAR(30) NOT NULL UNIQUE,
    des_est VARCHAR(40)
);

CREATE TABLE rol (
    cod_rol INT PRIMARY KEY AUTO_INCREMENT,
    nom_rol VARCHAR(30) NOT NULL UNIQUE,
    des_rol VARCHAR(40)
);

CREATE TABLE servicios (
    cod_ser INT PRIMARY KEY AUTO_INCREMENT,
    nom_ser VARCHAR(30) NOT NULL UNIQUE,
    des_ser VARCHAR(40),
    mod_ser VARCHAR(30)
);

CREATE TABLE usuario (
    cod_usu INT PRIMARY KEY AUTO_INCREMENT,
    nom_usu VARCHAR(30) NOT NULL,
    ape_usu VARCHAR(30) NOT NULL,
    numId_usu VARCHAR(10) UNIQUE NOT NULL,
    cod_tiid INT NOT NULL,
    cor_usu VARCHAR(150) NOT NULL UNIQUE,
    tel_usu VARCHAR(30),
    dir_usu VARCHAR(40),
    fechaNa_usu DATE,
    cod_rol INT NOT NULL,
    cod_est INT NOT NULL,
    con_usu VARCHAR(255) NOT NULL, -- Uso de 255 para almacenamiento seguro de contraseñas
    FOREIGN KEY (cod_tiid) REFERENCES tipoidentificacion(cod_tiid),
    FOREIGN KEY (cod_rol) REFERENCES rol(cod_rol),
    FOREIGN KEY (cod_est) REFERENCES estado(cod_est)
);

CREATE TABLE turnos (
    cod_tur CHAR(4) PRIMARY KEY,
    cod_ser INT NOT NULL,
    cod_usu INT NOT NULL, -- Paciente
    cod_med INT,          -- Médico (puede ser NULL si aún no se asigna)
    fecha_tur DATE NOT NULL,
    hora_tur TIME NOT NULL,
    FOREIGN KEY (cod_ser) REFERENCES servicios(cod_ser),
    FOREIGN KEY (cod_usu) REFERENCES usuario(cod_usu),
    FOREIGN KEY (cod_med) REFERENCES usuario(cod_usu)
);

-- 3. INSERCIÓN DE DATOS INICIALES
--------------------------------------------------------------------------------------

-- 3.1. Insertar Estados
INSERT INTO estado (nom_est, des_est) VALUES
( 'Activo', 'Cuenta o registro activo'),
( 'Inactivo', 'Cuenta o registro inactivo'),
( 'Pendiente', 'Registro o turno pendiente');

-- 3.2. Insertar Tipos de Identificación
INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES
('TI', 'Tarjeta de Identidad'),
('CC', 'Cédula de Ciudadanía'),
('CE', 'Cédula de Extranjería'),
('PA', 'Pasaporte');

-- 3.3. Insertar Roles
INSERT INTO rol (nom_rol, des_rol) VALUES
('Administrador', 'Usuario con privilegios administrativos'),
('Cliente', 'Usuario regular del sistema / Paciente'),
('Médico', 'Profesional de la salud'),
('Auxiliar', 'Personal de apoyo médico'),
('Recepcionista', 'Personal de recepción de la clínica');

-- 3.4. Insertar Servicios
INSERT INTO servicios (nom_ser, des_ser, mod_ser) VALUES
('Medicina General', 'Consulta con médico general', 'Presencial'),
('Odontología', 'Servicio de salud oral', 'Presencial'),
('Teleconsulta', 'Consulta médica virtual', 'Virtual');

-- 3.5. Insertar Usuarios de Prueba (Necesarios para FK en Turnos)
-- U1: Administrador (CC=2, Admin=1, Activo=1)
INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
VALUES ('Miguel', 'Hernandez', '1019765050', 2, 'miguel.h@clinicavitalis.com', '3215666370', 'carrera 11b #34-45sur', '2008-08-23', 1, 1, '123Admin');

-- U2: Médico (CC=2, Médico=3, Activo=1)
INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
VALUES ('Laura', 'Gomez', '900123456', 2, 'laura.gomez@clinicavitalis.com', '3109876543', 'Av. Principal #10-20', '1985-05-15', 3, 1, 'docLaura');

-- U3: Cliente/Paciente (TI=1, Cliente=2, Activo=1)
INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
VALUES ('Juan', 'Pérez', '1234567890', 1, 'juan@paciente.com', '3201234567', 'Calle 1 #2-3', '2000-01-01', 2, 1, 'contrasena');

-- 3.6. Insertar Turno de Prueba
INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur)
VALUES ('T001', 1, 3, 2, '2025-10-30', '10:00:00');


-- 4. PROCEDIMIENTOS ALMACENADOS (CRUD)
--------------------------------------------------------------------------------------
DELIMITER //

-- #################### USUARIO ####################
CREATE PROCEDURE InsertarUsuario(
    IN p_nom_usu VARCHAR(30), IN p_ape_usu VARCHAR(30), IN p_numId_usu VARCHAR(10),
    IN p_cod_tiid INT, IN p_cor_usu VARCHAR(150), IN p_tel_usu VARCHAR(30),
    IN p_dir_usu VARCHAR(40), IN p_fechaNa_usu DATE, IN p_cod_rol INT,
    IN p_cod_est INT, IN p_con_usu VARCHAR(255)
)
BEGIN
    INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
    VALUES (p_nom_usu, p_ape_usu, p_numId_usu, p_cod_tiid, p_cor_usu, p_tel_usu, p_dir_usu, p_fechaNa_usu, p_cod_rol, p_cod_est, p_con_usu);
END;
//

CREATE PROCEDURE ActualizarUsuario(
    IN p_cod_usu INT, IN p_nom_usu VARCHAR(30), IN p_ape_usu VARCHAR(30),
    IN p_cor_usu VARCHAR(150), IN p_tel_usu VARCHAR(30),
    IN p_dir_usu VARCHAR(40), IN p_cod_est INT
)
BEGIN
    UPDATE usuario
    SET nom_usu = p_nom_usu, ape_usu = p_ape_usu, cor_usu = p_cor_usu,
        tel_usu = p_tel_usu, dir_usu = p_dir_usu, cod_est = p_cod_est
    WHERE cod_usu = p_cod_usu;
END;
//

CREATE PROCEDURE EliminarUsuario(IN p_cod_usu INT)
BEGIN
    DELETE FROM usuario WHERE cod_usu = p_cod_usu;
END;
//

CREATE PROCEDURE ConsultarUsuarios()
BEGIN
    SELECT
        u.cod_usu, u.nom_usu, u.ape_usu, u.numId_usu, ti.sigla_tiid AS TipoID,
        u.cor_usu, r.nom_rol AS Rol, e.nom_est AS Estado
    FROM usuario u
    JOIN tipoidentificacion ti ON u.cod_tiid = ti.cod_tiid
    JOIN rol r ON u.cod_rol = r.cod_rol
    JOIN estado e ON u.cod_est = e.cod_est
    ORDER BY u.cod_usu;
END;
//

-- #################### TIPO IDENTIFICACION ####################
CREATE PROCEDURE agregar_tipoidentificacion(IN p_sigla CHAR(2), IN p_nombre VARCHAR(30))
BEGIN
    INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES (p_sigla, p_nombre);
END;
//

CREATE PROCEDURE actualizar_tipoidentificacion(IN p_cod INT, IN p_sigla CHAR(2), IN p_nombre VARCHAR(30))
BEGIN
    UPDATE tipoidentificacion
    SET sigla_tiid = p_sigla, nom_tiid = p_nombre WHERE cod_tiid = p_cod;
END;
//

CREATE PROCEDURE eliminar_tipoidentificacion(IN p_cod INT)
BEGIN
    DELETE FROM tipoidentificacion WHERE cod_tiid = p_cod;
END;
//

CREATE PROCEDURE consultar_tipoidentificacion()
BEGIN
    SELECT * FROM tipoidentificacion;
END;
//

-- #################### ESTADO ####################
CREATE PROCEDURE agregar_estado(IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40))
BEGIN
    INSERT INTO estado (nom_est, des_est) VALUES (p_nombre, p_descripcion);
END;
//

CREATE PROCEDURE actualizar_estado(IN p_cod INT, IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40))
BEGIN
    UPDATE estado
    SET nom_est = p_nombre, des_est = p_descripcion WHERE cod_est = p_cod;
END;
//

CREATE PROCEDURE eliminar_estado(IN p_cod INT)
BEGIN
    DELETE FROM estado WHERE cod_est = p_cod;
END;
//

CREATE PROCEDURE consultar_estado()
BEGIN
    SELECT * FROM estado;
END;
//

-- #################### ROL ####################
CREATE PROCEDURE agregar_rol(IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40))
BEGIN
    INSERT INTO rol (nom_rol, des_rol) VALUES (p_nombre, p_descripcion);
END;
//

CREATE PROCEDURE actualizar_rol(IN p_cod INT, IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40))
BEGIN
    UPDATE rol
    SET nom_rol = p_nombre, des_rol = p_descripcion WHERE cod_rol = p_cod;
END;
//

CREATE PROCEDURE eliminar_rol(IN p_cod INT)
BEGIN
    DELETE FROM rol WHERE cod_rol = p_cod;
END;
//

CREATE PROCEDURE consultar_rol()
BEGIN
    SELECT * FROM rol;
END;
//

-- #################### SERVICIOS ####################
CREATE PROCEDURE agregar_servicio(IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40), IN p_modalidad VARCHAR(30))
BEGIN
    INSERT INTO servicios (nom_ser, des_ser, mod_ser) VALUES (p_nombre, p_descripcion, p_modalidad);
END;
//

CREATE PROCEDURE actualizar_servicio(IN p_cod INT, IN p_nombre VARCHAR(30), IN p_descripcion VARCHAR(40), IN p_modalidad VARCHAR(30))
BEGIN
    UPDATE servicios
    SET nom_ser = p_nombre, des_ser = p_descripcion, mod_ser = p_modalidad WHERE cod_ser = p_cod;
END;
//

CREATE PROCEDURE eliminar_servicio(IN p_cod INT)
BEGIN
    DELETE FROM servicios WHERE cod_ser = p_cod;
END;
//

CREATE PROCEDURE consultar_servicios()
BEGIN
    SELECT * FROM servicios;
END;
//

-- #################### TURNOS ####################
CREATE PROCEDURE agregar_turno(
    IN p_cod_tur CHAR(4), IN p_cod_ser INT, IN p_cod_usu INT,
    IN p_cod_med INT, IN p_fecha DATE, IN p_hora TIME
)
BEGIN
    INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur)
    VALUES (p_cod_tur, p_cod_ser, p_cod_usu, p_cod_med, p_fecha, p_hora);
END;
//

CREATE PROCEDURE actualizar_turno(
    IN p_cod_tur CHAR(4), IN p_cod_ser INT, IN p_cod_usu INT,
    IN p_cod_med INT, IN p_fecha DATE, IN p_hora TIME
)
BEGIN
    UPDATE turnos
    SET cod_ser = p_cod_ser, cod_usu = p_cod_usu, cod_med = p_cod_med,
        fecha_tur = p_fecha, hora_tur = p_hora
    WHERE cod_tur = p_cod_tur;
END;
//

CREATE PROCEDURE eliminar_turno(IN p_cod_tur CHAR(4))
BEGIN
    DELETE FROM turnos WHERE cod_tur = p_cod_tur;
END;
//

CREATE PROCEDURE consultar_turnos()
BEGIN
    SELECT
        t.cod_tur, s.nom_ser AS Servicio,
        CONCAT(u_pac.nom_usu, ' ', u_pac.ape_usu) AS Paciente,
        COALESCE(CONCAT(u_med.nom_usu, ' ', u_med.ape_usu), 'No asignado') AS Medico,
        t.fecha_tur AS Fecha, t.hora_tur AS Hora
    FROM turnos t
    JOIN servicios s ON t.cod_ser = s.cod_ser
    JOIN usuario u_pac ON t.cod_usu = u_pac.cod_usu
    LEFT JOIN usuario u_med ON t.cod_med = u_med.cod_usu
    ORDER BY t.fecha_tur, t.hora_tur;
END;
//


