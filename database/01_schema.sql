-- =====================================================================
-- GPP - Sistema de Gestión de Prácticas Preprofesionales (Grupo G05)
-- Esquema MySQL 8.0 / MariaDB 10.4+ (sin CREATE DATABASE ni USE para
-- compatibilidad directa con Docker, XAMPP y Railway)
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- MÓDULO 1: USUARIOS Y SEGURIDAD (Mathew Alexis Ruiz Veliz)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(50)  NOT NULL,
    descripcion VARCHAR(200) NULL,
    UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(120) NOT NULL,
    correo         VARCHAR(150) NOT NULL,
    cedula         VARCHAR(13)  NULL,
    password_hash  VARCHAR(255) NOT NULL,
    rol_id         INT UNSIGNED NOT NULL,
    estado         ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    ultimo_acceso  DATETIME     NULL,
    creado_en      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuarios_correo (correo),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permisos (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rol_id         INT UNSIGNED NOT NULL,
    modulo         VARCHAR(40)  NOT NULL,
    puede_ver      TINYINT(1)   NOT NULL DEFAULT 1,
    puede_crear    TINYINT(1)   NOT NULL DEFAULT 0,
    puede_editar   TINYINT(1)   NOT NULL DEFAULT 0,
    puede_eliminar TINYINT(1)   NOT NULL DEFAULT 0,
    UNIQUE KEY uq_permisos_rol_modulo (rol_id, modulo),
    CONSTRAINT fk_permisos_rol FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bitacora (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT UNSIGNED NULL,
    accion      VARCHAR(60)  NOT NULL,
    detalle     VARCHAR(255) NULL,
    fecha       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_bitacora_fecha (fecha),
    CONSTRAINT fk_bitacora_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- MÓDULO 2: EMPRESAS Y CONVENIOS (Angela Mayerly Yagual Pintado)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS empresas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ruc        VARCHAR(13)  NOT NULL,
    nombre     VARCHAR(150) NOT NULL,
    sector     VARCHAR(100) NULL,
    direccion  VARCHAR(200) NULL,
    creado_en  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_empresas_ruc (ruc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS representantes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id  INT UNSIGNED NOT NULL,
    nombre      VARCHAR(120) NOT NULL,
    cargo       VARCHAR(100) NULL,
    correo      VARCHAR(150) NULL,
    CONSTRAINT fk_rep_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS convenios (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo       VARCHAR(40)  NOT NULL,
    empresa_id   INT UNSIGNED NOT NULL,
    fecha_inicio DATE         NOT NULL,
    fecha_fin    DATE         NOT NULL,
    estado       ENUM('vigente','por_vencer','vencido') NOT NULL DEFAULT 'vigente',
    UNIQUE KEY uq_convenios_codigo (codigo),
    CONSTRAINT fk_convenios_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vacantes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    convenio_id INT UNSIGNED NOT NULL,
    puesto      VARCHAR(120) NOT NULL,
    cupos       INT UNSIGNED NOT NULL DEFAULT 1,
    modalidad   ENUM('presencial','hibrida','virtual') NOT NULL DEFAULT 'presencial',
    CONSTRAINT fk_vacantes_convenio FOREIGN KEY (convenio_id) REFERENCES convenios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- MÓDULO 3: ESTUDIANTES Y POSTULACIONES (Ederson Stward Franco Carvajal)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS carreras (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre           VARCHAR(120) NOT NULL,
    horas_requeridas INT UNSIGNED NOT NULL DEFAULT 240,
    UNIQUE KEY uq_carreras_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS periodos_academicos (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo       VARCHAR(20)  NOT NULL,
    fecha_inicio DATE         NOT NULL,
    fecha_fin    DATE         NOT NULL,
    activo       TINYINT(1)   NOT NULL DEFAULT 1,
    UNIQUE KEY uq_periodos_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS estudiantes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT UNSIGNED NULL,
    cedula      VARCHAR(13)  NOT NULL,
    nombres     VARCHAR(120) NOT NULL,
    correo      VARCHAR(150) NULL,
    carrera_id  INT UNSIGNED NOT NULL,
    periodo_id  INT UNSIGNED NOT NULL,
    estado      ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    UNIQUE KEY uq_estudiantes_cedula (cedula),
    CONSTRAINT fk_est_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_est_carrera FOREIGN KEY (carrera_id) REFERENCES carreras(id),
    CONSTRAINT fk_est_periodo FOREIGN KEY (periodo_id) REFERENCES periodos_academicos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS postulaciones (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id  INT UNSIGNED NOT NULL,
    vacante_id     INT UNSIGNED NOT NULL,
    fecha          DATE         NOT NULL,
    estado         ENUM('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
    CONSTRAINT fk_post_estudiante FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    CONSTRAINT fk_post_vacante    FOREIGN KEY (vacante_id)    REFERENCES vacantes(id)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- MÓDULO 4: ASIGNACIÓN Y TUTORES (Base de datos para integridad con M6)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tutores (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT UNSIGNED NULL,
    nombre      VARCHAR(120) NOT NULL,
    tipo        ENUM('academico','empresarial') NOT NULL,
    empresa_id  INT UNSIGNED NULL,
    correo      VARCHAR(150) NULL,
    CONSTRAINT fk_tutores_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    CONSTRAINT fk_tutores_empresa FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS asignaciones (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    estudiante_id        INT UNSIGNED NOT NULL,
    vacante_id           INT UNSIGNED NOT NULL,
    tutor_academico_id   INT UNSIGNED NULL,
    tutor_empresarial_id INT UNSIGNED NULL,
    plan_practicas       TEXT         NULL,
    estado               ENUM('activa','reasignada','cancelada','finalizada') NOT NULL DEFAULT 'activa',
    fecha_asignacion     DATE         NOT NULL,
    CONSTRAINT fk_asig_estudiante FOREIGN KEY (estudiante_id)        REFERENCES estudiantes(id) ON DELETE CASCADE,
    CONSTRAINT fk_asig_vacante    FOREIGN KEY (vacante_id)           REFERENCES vacantes(id)    ON DELETE CASCADE,
    CONSTRAINT fk_asig_tutor_ac   FOREIGN KEY (tutor_academico_id)   REFERENCES tutores(id)     ON DELETE SET NULL,
    CONSTRAINT fk_asig_tutor_em   FOREIGN KEY (tutor_empresarial_id) REFERENCES tutores(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- MÓDULO 5: SEGUIMIENTO DE HORAS (Base de datos para integridad con M6)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS registro_horas (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    asignacion_id  INT UNSIGNED NOT NULL,
    fecha          DATE         NOT NULL,
    horas          DECIMAL(5,2) NOT NULL,
    actividad      TEXT         NOT NULL,
    estado         ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
    observacion    TEXT         NULL,
    CONSTRAINT fk_horas_asignacion FOREIGN KEY (asignacion_id) REFERENCES asignaciones(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS evaluaciones (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    asignacion_id  INT UNSIGNED NOT NULL,
    calificacion   DECIMAL(4,2) NOT NULL,
    observacion    TEXT         NULL,
    fecha          DATE         NOT NULL,
    CONSTRAINT fk_eval_asignacion FOREIGN KEY (asignacion_id) REFERENCES asignaciones(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- MÓDULO 6: REPORTES Y VALIDACIÓN INSTITUCIONAL (Jefferson Palma Coloma)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS validaciones (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    asignacion_id     INT UNSIGNED NOT NULL,
    horas_validadas   INT UNSIGNED NOT NULL DEFAULT 0,
    nota_final        DECIMAL(4,2) NOT NULL DEFAULT 0.00,
    estado            ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
    observaciones     TEXT         NULL,
    validado_por      INT UNSIGNED NULL,
    fecha_validacion  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_val_asignacion FOREIGN KEY (asignacion_id) REFERENCES asignaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_val_usuario    FOREIGN KEY (validado_por)  REFERENCES usuarios(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS informes_finales (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    validacion_id  INT UNSIGNED NOT NULL,
    resumen        TEXT         NULL,
    archivo_ruta   VARCHAR(255) NULL,
    fecha_entrega  DATE         NOT NULL,
    UNIQUE KEY uq_informes_validacion (validacion_id),
    CONSTRAINT fk_inf_validacion FOREIGN KEY (validacion_id) REFERENCES validaciones(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS certificados (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo_verificacion  VARCHAR(40)  NOT NULL,
    validacion_id        INT UNSIGNED NOT NULL,
    fecha_emision        DATE         NOT NULL,
    emitido_por          INT UNSIGNED NULL,
    UNIQUE KEY uq_cert_codigo (codigo_verificacion),
    UNIQUE KEY uq_cert_validacion (validacion_id),
    CONSTRAINT fk_cert_validacion FOREIGN KEY (validacion_id) REFERENCES validaciones(id) ON DELETE CASCADE,
    CONSTRAINT fk_cert_usuario    FOREIGN KEY (emitido_por)   REFERENCES usuarios(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
