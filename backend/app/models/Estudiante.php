<?php
/**
 * Modelo Estudiante (Módulo 3 — Estudiantes, carreras, periodos y postulaciones).
 */
class Estudiante
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(string $busqueda = ''): array
    {
        $sql = 'SELECT e.*, c.nombre AS carrera_nombre, p.codigo AS periodo_codigo
                FROM estudiantes e
                JOIN carreras c ON c.id = e.carrera_id
                JOIN periodos_academicos p ON p.id = e.periodo_id';
        $params = [];
        if ($busqueda !== '') {
            $sql .= ' WHERE e.nombres LIKE ? OR e.cedula LIKE ? OR c.nombre LIKE ?';
            $like = "%{$busqueda}%";
            $params = [$like, $like, $like];
        }
        $sql .= ' ORDER BY e.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM estudiantes WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $d): int
    {
        $sql = 'INSERT INTO estudiantes (cedula, nombres, correo, carrera_id, periodo_id, estado)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['cedula'],
            $d['nombres'],
            $d['correo'] ?: null,
            (int) $d['carrera_id'],
            (int) $d['periodo_id'],
            $d['estado'] ?: 'activo',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $sql = 'UPDATE estudiantes SET cedula = ?, nombres = ?, correo = ?, carrera_id = ?, periodo_id = ?, estado = ? WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['cedula'],
            $d['nombres'],
            $d['correo'] ?: null,
            (int) $d['carrera_id'],
            (int) $d['periodo_id'],
            $d['estado'] ?: 'activo',
            $id,
        ]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM estudiantes WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function listarCarreras(): array
    {
        return $this->db->query('SELECT * FROM carreras ORDER BY nombre ASC')->fetchAll();
    }

    public function listarPeriodos(): array
    {
        return $this->db->query('SELECT * FROM periodos_academicos ORDER BY id DESC')->fetchAll();
    }

    public function listarVacantes(): array
    {
        $sql = 'SELECT v.id, v.puesto, v.cupos, v.modalidad, e.nombre AS empresa_nombre
                FROM vacantes v
                JOIN convenios c ON c.id = v.convenio_id
                JOIN empresas e ON e.id = c.empresa_id
                ORDER BY v.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function listarPostulaciones(): array
    {
        $sql = 'SELECT po.id, po.fecha, po.estado, es.nombres AS estudiante_nombre,
                       ca.nombre AS carrera_nombre, v.puesto, em.nombre AS empresa_nombre
                FROM postulaciones po
                JOIN estudiantes es ON es.id = po.estudiante_id
                JOIN carreras ca ON ca.id = es.carrera_id
                JOIN vacantes v ON v.id = po.vacante_id
                JOIN convenios co ON co.id = v.convenio_id
                JOIN empresas em ON em.id = co.empresa_id
                ORDER BY po.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function crearPostulacion(int $estudianteId, int $vacanteId): void
    {
        $stmt = $this->db->prepare('INSERT INTO postulaciones (estudiante_id, vacante_id, fecha, estado) VALUES (?, ?, CURDATE(), "pendiente")');
        $stmt->execute([$estudianteId, $vacanteId]);
    }

    public function cambiarEstadoPostulacion(int $id, string $estado): void
    {
        $stmt = $this->db->prepare('UPDATE postulaciones SET estado = ? WHERE id = ?');
        $stmt->execute([$estado, $id]);
    }
}
