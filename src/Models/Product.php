<?php

class Product
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        try {
            $stmt = $this->db->query("SELECT * FROM productos ORDER BY id DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            throw new Exception('Error al obtener productos');
        }
    }

    public function getById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productos WHERE id = :id");

            $stmt->execute([
                ':id' => $id
            ]);

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            throw new Exception('Error al obtener el producto');
        }
    }

    public function create($nombre, $descripcion, $precio)
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO productos (nombre, descripcion, precio)
                 VALUES (:nombre, :descripcion, :precio)"
            );

            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio
            ]);

            return $this->db->lastInsertId();

        } catch (PDOException $e) {
            throw new Exception('Error al crear producto');
        }
    }

    public function update($id, $nombre, $descripcion, $precio)
    {
        try {
            $stmt = $this->db->prepare(
                "UPDATE productos
                 SET nombre = :nombre,
                     descripcion = :descripcion,
                     precio = :precio
                 WHERE id = :id"
            );

            return $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            throw new Exception('Error al actualizar producto');
        }
    }

    public function delete($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM productos WHERE id = :id");

            return $stmt->execute([
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            throw new Exception('Error al eliminar producto');
        }
    }
}