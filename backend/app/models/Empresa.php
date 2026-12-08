<?php
/**
 * Modelo Empresa (Módulo 2 — Empresas, convenios y vacantes).
 */
class Empresa
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(string $busqueda = ''): array
    {
        $sql = 'SELECT * FROM empresas';
        $params = [];
        if ($busqueda !== '') {
            $sql .= ' WHERE nombre LIKE ? OR ruc LIKE ? OR sector LIKE ?';
            $like = "%{$busqueda}%";
            $params = [$like, $like, $like];
        }
        $sql .= ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM empresas WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO empresas (ruc, nombre, sector, direccion) VALUES (?, ?, ?, ?)');
        $stmt->execute([$d['ruc'], $d['nombre'], $d['sector'] ?: null, $d['direccion'] ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $stmt = $this->db->prepare('UPDATE empresas SET ruc = ?, nombre = ?, sector = ?, direccion = ? WHERE id = ?');
        $stmt->execute([$d['ruc'], $d['nombre'], $d['sector'] ?: null, $d['direccion'] ?: null, $id]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM empresas WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function listarConvenios(): array
    {
        $sql = 'SELECT c.*, e.nombre AS empresa_nombre
                FROM convenios c
                JOIN empresas e ON e.id = c.empresa_id
                ORDER BY c.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function crearConvenio(array $d): void
    {
        $stmt = $this->db->prepare('INSERT INTO convenios (codigo, empresa_id, fecha_inicio, fecha_fin, estado) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$d['codigo'], (int) $d['empresa_id'], $d['fecha_inicio'], $d['fecha_fin'], $d['estado'] ?: 'vigente']);
    }

    public function eliminarConvenio(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM convenios WHERE id = ?');
        $stmt->execute([$id]);
    }
}
