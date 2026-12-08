<?php
/**
 * Modelo RegistroHoras (Módulo 5 — Seguimiento de horas prácticas y evaluaciones).
 */
class RegistroHoras
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listarAsignacionesConAvance(): array
    {
        $sql = 'SELECT a.id, es.nombres AS estudiante_nombre, ca.nombre AS carrera_nombre,
                       ca.horas_requeridas, em.nombre AS empresa_nombre, va.puesto,
                       COALESCE(te.nombre, "Sin asignar") AS tutor_empresarial,
                       COALESCE((SELECT SUM(h.horas) FROM registro_horas h WHERE h.asignacion_id = a.id AND h.estado = "aprobado"), 0) AS horas_aprobadas
                FROM asignaciones a
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                LEFT JOIN tutores te ON te.id = a.tutor_empresarial_id
                ORDER BY a.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function listarRegistros(int $asignacionId = 0, string $estado = ''): array
    {
        $sql = 'SELECT h.*, es.nombres AS estudiante_nombre, em.nombre AS empresa_nombre
                FROM registro_horas h
                JOIN asignaciones a ON a.id = h.asignacion_id
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                WHERE 1=1';
        $params = [];
        if ($asignacionId > 0) {
            $sql .= ' AND h.asignacion_id = ?';
            $params[] = $asignacionId;
        }
        if ($estado !== '') {
            $sql .= ' AND h.estado = ?';
            $params[] = $estado;
        }
        $sql .= ' ORDER BY h.fecha DESC, h.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM registro_horas WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $d): int
    {
        $sql = 'INSERT INTO registro_horas (asignacion_id, fecha, horas, actividad, estado, observacion)
                VALUES (?, ?, ?, ?, "pendiente", ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['asignacion_id'],
            $d['fecha'],
            (float) $d['horas'],
            $d['actividad'],
            $d['observacion'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $sql = 'UPDATE registro_horas SET asignacion_id = ?, fecha = ?, horas = ?, actividad = ?, observacion = ? WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['asignacion_id'],
            $d['fecha'],
            (float) $d['horas'],
            $d['actividad'],
            $d['observacion'] ?: null,
            $id,
        ]);
    }

    public function cambiarEstado(int $id, string $estado, ?string $observacion = null): void
    {
        $stmt = $this->db->prepare('UPDATE registro_horas SET estado = ?, observacion = COALESCE(?, observacion) WHERE id = ?');
        $stmt->execute([$estado, $observacion !== '' ? $observacion : null, $id]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM registro_horas WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function listarEvaluaciones(int $asignacionId = 0): array
    {
        $sql = 'SELECT ev.*, es.nombres AS estudiante_nombre, em.nombre AS empresa_nombre
                FROM evaluaciones ev
                JOIN asignaciones a ON a.id = ev.asignacion_id
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id';
        $params = [];
        if ($asignacionId > 0) {
            $sql .= ' WHERE ev.asignacion_id = ?';
            $params[] = $asignacionId;
        }
        $sql .= ' ORDER BY ev.fecha DESC, ev.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function crearEvaluacion(int $asignacionId, float $calificacion, string $observacion): void
    {
        $stmt = $this->db->prepare('INSERT INTO evaluaciones (asignacion_id, calificacion, observacion, fecha) VALUES (?, ?, ?, CURDATE())');
        $stmt->execute([$asignacionId, $calificacion, $observacion ?: null]);
    }

    public function eliminarEvaluacion(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM evaluaciones WHERE id = ?');
        $stmt->execute([$id]);
    }
}
