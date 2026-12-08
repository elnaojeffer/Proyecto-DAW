<?php
/**
 * Modelo Asignacion (Módulo 4 — Asignación de prácticas, tutores y carta de asignación).
 */
class Asignacion
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(string $busqueda = '', string $estado = ''): array
    {
        $sql = 'SELECT a.*,
                       es.nombres AS estudiante_nombre, es.cedula AS estudiante_cedula,
                       ca.nombre AS carrera_nombre,
                       va.puesto AS vacante_puesto, va.cupos AS vacante_cupos,
                       em.nombre AS empresa_nombre,
                       COALESCE(ta.nombre, "Sin asignar") AS tutor_academico_nombre,
                       COALESCE(te.nombre, "Sin asignar") AS tutor_empresarial_nombre
                FROM asignaciones a
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                LEFT JOIN tutores ta ON ta.id = a.tutor_academico_id
                LEFT JOIN tutores te ON te.id = a.tutor_empresarial_id
                WHERE 1=1';

        $params = [];
        if ($estado !== '') {
            $sql .= ' AND a.estado = ?';
            $params[] = $estado;
        }
        if ($busqueda !== '') {
            $sql .= ' AND (es.nombres LIKE ? OR em.nombre LIKE ? OR va.puesto LIKE ?)';
            $like = "%{$busqueda}%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= ' ORDER BY a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT a.*,
                       es.nombres AS estudiante_nombre, es.cedula AS estudiante_cedula,
                       ca.nombre AS carrera_nombre,
                       pe.codigo AS periodo_codigo,
                       va.puesto AS vacante_puesto,
                       em.nombre AS empresa_nombre, em.direccion AS empresa_direccion,
                       COALESCE(ta.nombre, "Sin asignar") AS tutor_academico_nombre,
                       COALESCE(te.nombre, "Sin asignar") AS tutor_empresarial_nombre
                FROM asignaciones a
                JOIN estudiantes es ON es.id = a.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN periodos_academicos pe ON pe.id = es.periodo_id
                JOIN vacantes va ON va.id = a.vacante_id
                JOIN convenios co ON co.id = va.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                LEFT JOIN tutores ta ON ta.id = a.tutor_academico_id
                LEFT JOIN tutores te ON te.id = a.tutor_empresarial_id
                WHERE a.id = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listarTutoresPorTipo(string $tipo): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tutores WHERE tipo = ? ORDER BY nombre ASC');
        $stmt->execute([$tipo]);
        return $stmt->fetchAll();
    }

    public function listarVacantesConCupos(): array
    {
        $sql = 'SELECT v.id, v.puesto, v.cupos, v.modalidad, e.nombre AS empresa_nombre,
                       (SELECT COUNT(*) FROM asignaciones a WHERE a.vacante_id = v.id AND a.estado IN ("activa","reasignada")) AS ocupados
                FROM vacantes v
                JOIN convenios c ON c.id = v.convenio_id
                JOIN empresas e ON e.id = c.empresa_id
                ORDER BY e.nombre ASC, v.puesto ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function tieneCupoDisponible(int $vacanteId, int $excluirAsignacionId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT cupos FROM vacantes WHERE id = ?');
        $stmt->execute([$vacanteId]);
        $cupos = (int) $stmt->fetchColumn();

        $sql = 'SELECT COUNT(*) FROM asignaciones WHERE vacante_id = ? AND estado IN ("activa","reasignada")';
        $params = [$vacanteId];
        if ($excluirAsignacionId > 0) {
            $sql .= ' AND id <> ?';
            $params[] = $excluirAsignacionId;
        }
        $stmt2 = $this->db->prepare($sql);
        $stmt2->execute($params);
        $ocupados = (int) $stmt2->fetchColumn();

        return $ocupados < $cupos;
    }

    public function crear(array $d): int
    {
        $sql = 'INSERT INTO asignaciones (estudiante_id, vacante_id, tutor_academico_id, tutor_empresarial_id, plan_practicas, estado, fecha_asignacion)
                VALUES (?, ?, ?, ?, ?, "activa", CURDATE())';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['estudiante_id'],
            (int) $d['vacante_id'],
            $d['tutor_academico_id'] ?: null,
            $d['tutor_empresarial_id'] ?: null,
            $d['plan_practicas'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $sql = 'UPDATE asignaciones
                SET estudiante_id = ?, vacante_id = ?, tutor_academico_id = ?, tutor_empresarial_id = ?, plan_practicas = ?, estado = ?
                WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            (int) $d['estudiante_id'],
            (int) $d['vacante_id'],
            $d['tutor_academico_id'] ?: null,
            $d['tutor_empresarial_id'] ?: null,
            $d['plan_practicas'] ?: null,
            $d['estado'] ?: 'reasignada',
            $id,
        ]);
    }

    public function cambiarEstado(int $id, string $estado): void
    {
        $stmt = $this->db->prepare('UPDATE asignaciones SET estado = ? WHERE id = ?');
        $stmt->execute([$estado, $id]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM asignaciones WHERE id = ?');
        $stmt->execute([$id]);
    }
}
