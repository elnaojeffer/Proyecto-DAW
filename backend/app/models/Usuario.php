<?php
/**
 * Modelo Usuario (Módulo 1 — Usuarios, roles, permisos y bitácora).
 */
class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function buscarPorCorreo(string $correo): ?array
    {
        $sql = 'SELECT u.*, r.nombre AS rol_nombre
                FROM usuarios u
                JOIN roles r ON r.id = u.rol_id
                WHERE u.correo = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT u.*, r.nombre AS rol_nombre
                FROM usuarios u
                JOIN roles r ON r.id = u.rol_id
                WHERE u.id = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function actualizarHash(int $id, string $hash): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET password_hash = ? WHERE id = ?');
        $stmt->execute([$hash, $id]);
    }

    public function registrarAcceso(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function obtenerPermisosPorRol(int $rolId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM permisos WHERE rol_id = ?');
        $stmt->execute([$rolId]);
        $map = [];
        foreach ($stmt->fetchAll() as $p) {
            $map[$p['modulo']] = $p;
        }
        return $map;
    }

    public function listar(string $busqueda = ''): array
    {
        $sql = 'SELECT u.id, u.nombre, u.correo, u.cedula, u.estado, u.ultimo_acceso, r.nombre AS rol_nombre
                FROM usuarios u
                JOIN roles r ON r.id = u.rol_id';
        $params = [];
        if ($busqueda !== '') {
            $sql .= ' WHERE u.nombre LIKE ? OR u.correo LIKE ? OR u.cedula LIKE ?';
            $like = "%{$busqueda}%";
            $params = [$like, $like, $like];
        }
        $sql .= ' ORDER BY u.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listarRoles(): array
    {
        return $this->db->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
    }

    public function crear(array $d): int
    {
        $hash = password_hash($d['password'], PASSWORD_BCRYPT);
        $sql = 'INSERT INTO usuarios (nombre, correo, cedula, password_hash, rol_id, estado)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['nombre'],
            $d['correo'],
            $d['cedula'] ?: null,
            $hash,
            (int) $d['rol_id'],
            $d['estado'] ?: 'activo',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        if (!empty($d['password'])) {
            $hash = password_hash($d['password'], PASSWORD_BCRYPT);
            $sql = 'UPDATE usuarios SET nombre = ?, correo = ?, cedula = ?, password_hash = ?, rol_id = ?, estado = ? WHERE id = ?';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$d['nombre'], $d['correo'], $d['cedula'] ?: null, $hash, (int) $d['rol_id'], $d['estado'], $id]);
        } else {
            $sql = 'UPDATE usuarios SET nombre = ?, correo = ?, cedula = ?, rol_id = ?, estado = ? WHERE id = ?';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$d['nombre'], $d['correo'], $d['cedula'] ?: null, (int) $d['rol_id'], $d['estado'], $id]);
        }
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function listarBitacora(int $limite = 40): array
    {
        $sql = 'SELECT b.id, b.accion, b.detalle, b.fecha, COALESCE(u.nombre, "Sistema") AS usuario
                FROM bitacora b
                LEFT JOIN usuarios u ON u.id = b.usuario_id
                ORDER BY b.id DESC
                LIMIT ' . (int) $limite;
        return $this->db->query($sql)->fetchAll();
    }
}
