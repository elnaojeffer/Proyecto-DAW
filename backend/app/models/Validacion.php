<?php
/**
 * Modelo Validacion (Módulo 6 — Reportes, validación institucional y certificados · Jefferson Palma).
 */
class Validacion
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(array $filtros = []): array
    {
        $sql = 'SELECT v.id, v.asignacion_id, v.horas_validadas, v.nota_final, v.estado,
                       v.observaciones, v.fecha_validacion,
                       es.nombres AS estudiante_nombre, es.cedula AS estudiante_cedula,
                       ca.nombre AS carrera_nombre, ca.horas_requeridas,
                       pe.codigo AS periodo_codigo,
                       em.nombre AS empresa_nombre,
                       va.puesto AS vacante_puesto,
                       cert.codigo_verificacion AS certificado_codigo,
                       COALESCE(u.nombre, "—") AS validador_nombre
                FROM validaciones v
                JOIN asignaciones a ON a.id = v.asignacion_id
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN periodos_academicos pe ON pe.id = es.periodo_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                LEFT JOIN certificados cert ON cert.validacion_id = v.id
                LEFT JOIN usuarios u ON u.id = v.validado_por
                WHERE 1=1';

        $params = [];
        if (!empty($filtros['estado'])) {
            $sql .= ' AND v.estado = ?';
            $params[] = $filtros['estado'];
        }
        if (!empty($filtros['carrera_id'])) {
            $sql .= ' AND ca.id = ?';
            $params[] = (int) $filtros['carrera_id'];
        }
        if (!empty($filtros['empresa_id'])) {
            $sql .= ' AND em.id = ?';
            $params[] = (int) $filtros['empresa_id'];
        }
        if (!empty($filtros['periodo_id'])) {
            $sql .= ' AND pe.id = ?';
            $params[] = (int) $filtros['periodo_id'];
        }
        if (!empty($filtros['q'])) {
            $sql .= ' AND (es.nombres LIKE ? OR es.cedula LIKE ? OR em.nombre LIKE ?)';
            $like = '%' . $filtros['q'] . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY v.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT v.*,
                       es.nombres AS estudiante_nombre, es.cedula AS estudiante_cedula,
                       ca.nombre AS carrera_nombre, ca.horas_requeridas,
                       pe.codigo AS periodo_codigo,
                       em.nombre AS empresa_nombre, va.puesto AS vacante_puesto,
                       cert.codigo_verificacion AS certificado_codigo,
                       cert.fecha_emision AS certificado_fecha
                FROM validaciones v
                JOIN asignaciones a ON a.id = v.asignacion_id
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN periodos_academicos pe ON pe.id = es.periodo_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                LEFT JOIN certificados cert ON cert.validacion_id = v.id
                WHERE v.id = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listarAsignacionesDisponibles(): array
    {
        $sql = 'SELECT a.id, es.nombres AS estudiante_nombre, ca.nombre AS carrera_nombre,
                       em.nombre AS empresa_nombre, va.puesto,
                       COALESCE((SELECT SUM(h.horas) FROM registro_horas h WHERE h.asignacion_id = a.id AND h.estado = "aprobado"), 0) AS horas_aprobadas,
                       COALESCE((SELECT ev.calificacion FROM evaluaciones ev WHERE ev.asignacion_id = a.id ORDER BY ev.id DESC LIMIT 1), 0) AS ultima_nota
                FROM asignaciones a
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                ORDER BY a.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function crear(array $d, ?int $validadorId): int
    {
        $sql = 'INSERT INTO validaciones (asignacion_id, horas_validadas, nota_final, estado, observaciones, validado_por)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['asignacion_id'],
            (int) $d['horas_validadas'],
            (float) $d['nota_final'],
            $d['estado'],
            $d['observaciones'] ?: null,
            $validadorId,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d, ?int $validadorId): void
    {
        $sql = 'UPDATE validaciones
                SET horas_validadas = ?, nota_final = ?, estado = ?, observaciones = ?, validado_por = ?, fecha_validacion = NOW()
                WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['horas_validadas'],
            (float) $d['nota_final'],
            $d['estado'],
            $d['observaciones'] ?: null,
            $validadorId,
            $id,
        ]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM validaciones WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function obtenerOGenerarCertificado(int $validacionId, ?int $emisorId): ?array
    {
        $val = $this->obtenerPorId($validacionId);
        if (!$val || $val['estado'] !== 'aprobado') {
            return null;
        }
        if (empty($val['certificado_codigo'])) {
            $codigo = sprintf('CERT-GPP-%s-%04d', date('Y'), $validacionId);
            $stmt = $this->db->prepare('INSERT IGNORE INTO certificados (codigo_verificacion, validacion_id, fecha_emision, emitido_por) VALUES (?, ?, CURDATE(), ?)');
            $stmt->execute([$codigo, $validacionId, $emisorId]);
            $val = $this->obtenerPorId($validacionId);
        }
        return $val;
    }

    public function resumenIndicadores(): array
    {
        $sql = 'SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN estado = "aprobado" THEN 1 ELSE 0 END) AS aprobadas,
                    SUM(CASE WHEN estado = "pendiente" THEN 1 ELSE 0 END) AS pendientes,
                    SUM(CASE WHEN estado = "rechazado" THEN 1 ELSE 0 END) AS rechazadas,
                    ROUND(AVG(nota_final), 2) AS promedio_nota
                FROM validaciones';
        return $this->db->query($sql)->fetch() ?: [];
    }
}
