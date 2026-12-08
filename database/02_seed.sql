-- =====================================================================
-- GPP - Datos iniciales de demostración (Grupo G05)
-- Cuenta demo: admin@practicas.local / Admin12345
-- =====================================================================

SET NAMES utf8mb4;

INSERT IGNORE INTO roles (id, nombre, descripcion) VALUES
(1, 'Administrador', 'Acceso total al sistema'),
(2, 'Coordinador', 'Gestión institucional de prácticas y validaciones'),
(3, 'Tutor académico', 'Seguimiento académico de estudiantes'),
(4, 'Tutor empresarial', 'Aprobación de horas y evaluación en empresa'),
(5, 'Estudiante', 'Postulación y registro de horas');

-- Nota: AuthController actualiza el placeholder a password_hash('Admin12345', PASSWORD_BCRYPT)
-- en el primer login si todavía no está hasheado con bcrypt.
INSERT IGNORE INTO usuarios (id, nombre, correo, cedula, password_hash, rol_id, estado) VALUES
(1, 'Administrador Sistema', 'admin@practicas.local', '0912345678', 'DEMO_SEED:Admin12345', 1, 'activo'),
(2, 'Jefferson Palma Coloma', 'coordinador@practicas.local', '0950001122', 'DEMO_SEED:Admin12345', 2, 'activo'),
(3, 'Mathew Ruiz Veliz', 'mathew@practicas.local', '0950002233', 'DEMO_SEED:Admin12345', 1, 'activo'),
(4, 'Angela Yagual Pintado', 'angela@practicas.local', '0950003344', 'DEMO_SEED:Admin12345', 2, 'activo'),
(5, 'Ederson Franco Carvajal', 'ederson@practicas.local', '0950004455', 'DEMO_SEED:Admin12345', 2, 'activo');

INSERT IGNORE INTO permisos (rol_id, modulo, puede_ver, puede_crear, puede_editar, puede_eliminar) VALUES
(1, 'usuarios',     1, 1, 1, 1),
(1, 'empresas',     1, 1, 1, 1),
(1, 'estudiantes',  1, 1, 1, 1),
(1, 'asignaciones', 1, 1, 1, 1),
(1, 'horas',        1, 1, 1, 1),
(1, 'reportes',     1, 1, 1, 1),
(2, 'usuarios',     0, 0, 0, 0),
(2, 'empresas',     1, 1, 1, 0),
(2, 'estudiantes',  1, 1, 1, 0),
(2, 'asignaciones', 1, 1, 1, 0),
(2, 'horas',        1, 0, 0, 0),
(2, 'reportes',     1, 1, 1, 1);

INSERT IGNORE INTO carreras (id, nombre, horas_requeridas) VALUES
(1, 'Ingeniería en Software', 240),
(2, 'Tecnologías de la Información', 240),
(3, 'Ingeniería en Sistemas', 240);

INSERT IGNORE INTO periodos_academicos (id, codigo, fecha_inicio, fecha_fin, activo) VALUES
(1, '2026-CII', '2026-10-12', '2027-02-25', 1),
(2, '2026-CI',  '2026-04-01', '2026-08-15', 0);

INSERT IGNORE INTO empresas (id, ruc, nombre, sector, direccion) VALUES
(1, '0990005737001', 'Banco del Pacífico', 'Banca y Finanzas', 'Av. Francisco de Orellana, Guayaquil'),
(2, '0968599020001', 'CNEL EP', 'Energía Eléctrica', 'Av. del Bombero, Ceibos, Guayaquil'),
(3, '0991234567001', 'Claro Ecuador', 'Telecomunicaciones', 'Av. Amazonas y Naciones Unidas');

INSERT IGNORE INTO representantes (id, empresa_id, nombre, cargo, correo) VALUES
(1, 1, 'Ing. Roberto Méndez', 'Jefe de Talento Humano', 'rmendez@pacifico.fin.ec'),
(2, 2, 'Lcda. Laura Gómez', 'Coordinadora de RRHH', 'lgomez@cnel.gob.ec'),
(3, 3, 'Ing. Sofía Vera', 'Líder de Desarrollo', 'svera@claro.com.ec');

INSERT IGNORE INTO convenios (id, codigo, empresa_id, fecha_inicio, fecha_fin, estado) VALUES
(1, 'CONV-2026-01', 1, '2026-01-15', '2028-01-15', 'vigente'),
(2, 'CONV-2026-02', 2, '2026-03-01', '2027-03-01', 'vigente'),
(3, 'CONV-2026-03', 3, '2025-12-01', '2026-12-30', 'por_vencer');

INSERT IGNORE INTO vacantes (id, convenio_id, puesto, cupos, modalidad) VALUES
(1, 1, 'Desarrollo Web Frontend', 3, 'hibrida'),
(2, 2, 'Soporte Técnico y Redes', 2, 'presencial'),
(3, 3, 'Desarrollo Backend PHP', 2, 'virtual');

INSERT IGNORE INTO estudiantes (id, cedula, nombres, correo, carrera_id, periodo_id, estado) VALUES
(1, '0930845221', 'María López', 'maria.lopez@ug.edu.ec', 1, 1, 'activo'),
(2, '0928193507', 'Carlos Mora', 'carlos.mora@ug.edu.ec', 2, 1, 'activo'),
(3, '0931442905', 'Andrea Ruiz', 'andrea.ruiz@ug.edu.ec', 3, 1, 'activo'),
(4, '0927630184', 'Luis Martínez', 'luis.martinez@ug.edu.ec', 1, 1, 'activo');

INSERT IGNORE INTO postulaciones (id, estudiante_id, vacante_id, fecha, estado) VALUES
(1, 1, 1, '2026-11-10', 'aprobada'),
(2, 2, 2, '2026-11-12', 'aprobada'),
(3, 3, 3, '2026-11-15', 'aprobada'),
(4, 4, 1, '2026-11-20', 'pendiente');

INSERT IGNORE INTO tutores (id, nombre, tipo, empresa_id, correo) VALUES
(1, 'Ing. Pedro Sánchez', 'academico', NULL, 'pedro.sanchez@ug.edu.ec'),
(2, 'Ing. Laura Gómez', 'academico', NULL, 'laura.gomez@ug.edu.ec'),
(3, 'Lcdo. Jorge Ramírez', 'empresarial', 1, 'jramirez@pacifico.fin.ec'),
(4, 'Ing. Paola Vera', 'empresarial', 2, 'pvera@cnel.gob.ec');

INSERT IGNORE INTO asignaciones (id, estudiante_id, vacante_id, tutor_academico_id, tutor_empresarial_id, plan_practicas, estado, fecha_asignacion) VALUES
(1, 1, 1, 1, 3, 'Desarrollo de módulos web internos', 'finalizada', '2026-10-15'),
(2, 2, 2, 2, 4, 'Soporte de infraestructura y monitoreo', 'finalizada', '2026-10-18'),
(3, 3, 3, 1, 4, 'Mantenimiento de servicios backend', 'activa', '2026-10-20');

INSERT IGNORE INTO registro_horas (id, asignacion_id, fecha, horas, actividad, estado) VALUES
(1, 1, '2026-11-20', 120.00, 'Maquetación e integración frontend', 'aprobado'),
(2, 1, '2026-12-01', 120.00, 'Pruebas funcionales y documentación', 'aprobado'),
(3, 2, '2026-11-25', 240.00, 'Soporte técnico en redes y servidores', 'aprobado'),
(4, 3, '2026-11-28', 120.00, 'Desarrollo de endpoints iniciales', 'aprobado');

INSERT IGNORE INTO evaluaciones (id, asignacion_id, calificacion, observacion, fecha) VALUES
(1, 1, 9.20, 'Excelente desempeño y puntualidad', '2026-12-02'),
(2, 2, 8.50, 'Buen cumplimiento de objetivos', '2026-12-02'),
(3, 3, 6.40, 'Horas incompletas al corte parcial', '2026-12-03');

INSERT IGNORE INTO validaciones (id, asignacion_id, horas_validadas, nota_final, estado, observaciones, validado_por) VALUES
(1, 1, 240, 9.20, 'pendiente', 'Cumple horas requeridas; pendiente firma final de coordinación.', 2),
(2, 2, 240, 8.50, 'aprobado',  'Práctica validada satisfactoriamente. Apto para certificado.', 2),
(3, 3, 120, 6.40, 'rechazado', 'No cumple el mínimo de 240 horas requeridas.', 2);

INSERT IGNORE INTO certificados (id, codigo_verificacion, validacion_id, fecha_emision, emitido_por) VALUES
(1, 'CERT-GPP-2026-0001', 2, '2026-12-04', 2);

INSERT IGNORE INTO bitacora (usuario_id, accion, detalle) VALUES
(1, 'INIT_SISTEMA', 'Carga inicial de base de datos GPP Grupo G05');
