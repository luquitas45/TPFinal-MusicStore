<?php
require_once __DIR__ . "/../config/DataBase.php";

class ProductModel {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }


    public function getAll() {
        $query = "SELECT * FROM producto WHERE procantstock > 0";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id) {
        $query = "SELECT * FROM producto WHERE idproducto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllAdmin() {
        $query = "SELECT * FROM producto";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nombre, $detalle, $stock) {
        $query = "INSERT INTO producto (pronombre, prodetalle, procantstock) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$nombre, $detalle, $stock]);
    }

    public function update($id, $nombre, $detalle, $stock) {
        $query = "UPDATE producto SET pronombre = ?, prodetalle = ?, procantstock = ? WHERE idproducto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$nombre, $detalle, $stock, $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM producto WHERE idproducto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}