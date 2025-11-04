-- Active: 1760203782895@@127.0.0.1@3306@clinica_salus


CREATE DATABASE Clinica_Salus;
USE Clinica_Salus;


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
    dir_usu VARCHAR(100), -- MEJORA: Aumentado de 40 a 100
    fechaNa_usu DATE,
    gen_usu VARCHAR(20),
    cod_rol INT NOT NULL,
    cod_est INT NOT NULL,
    fech_reg_usu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    con_usu VARCHAR(255) NOT NULL
);

CREATE TABLE turnos (
    cod_tur CHAR(4) PRIMARY KEY,
    cod_ser INT NOT NULL,
    cod_usu INT NOT NULL, -- Paciente
    cod_med INT NULL, -- Médico (puede ser NULL si no está asignado)
    fecha_tur DATE NOT NULL,
    hora_tur TIME NOT NULL,
    estado_tur ENUM('Pendiente', 'Confirmado', 'Cancelado', 'Completado') DEFAULT 'Pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fecha_hora (fecha_tur, hora_tur),
    INDEX idx_paciente (cod_usu),
    INDEX idx_medico (cod_med),
    INDEX idx_servicio (cod_ser),
    INDEX idx_cod_tur (cod_tur)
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

-- 3.5. Insertar Usuarios de Prueba
INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, gen_usu, cod_rol, cod_est, con_usu)
VALUES ('Miguel', 'Hernandez', '1019765050', 2, 'miguel.h@clinicavitalis.com', '3215666370', 'carrera 11b #34-45sur', '2008-08-23', 'Masculino', 1, 1, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi'),
       ('Laura', 'Gomez', '900123456', 2, 'laura.gomez@clinicavitalis.com', '3109876543', 'Av. Principal #10-20', '1985-05-15', 'Femenino', 3, 1, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi'),
       ('Juan', 'Pérez', '1234567890', 1, 'juan@paciente.com', '3201234567', 'Calle 1 #2-3', '2000-01-01', 'Masculino', 2, 1, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi'),
       ('Brandon', 'Admin', '1234567891', 2, 'brandon@gmail.com', '3001234567', 'Calle Admin #1', '1990-01-01', 'Masculino', 1, 1, '$2y$10$HDLVSbyjdBhIqZPU9Dfe8uUQuQmeuBiT.YKyU8XaIQ6uKwm3vMJBS');

-- 3.6. Insertar Turno de Prueba
INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur, estado_tur)
VALUES ('T001', 1, 3, 2, '2025-10-30', '10:00:00', 'Confirmado');
