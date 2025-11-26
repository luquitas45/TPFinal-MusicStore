<?php
require_once __DIR__ . "/../config/DataBase.php";

class PurchaseModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }


    private function getFictionalPrice($idProducto) {
        return 100 + ($idProducto * 50);
    }


    public function finalizarCompra($idUsuario, $carrito) {
        try {
            $this->db->beginTransaction();

            $queryCompra = "INSERT INTO compra (cofecha, idusuario) VALUES (NOW(), ?)";
            $stmt = $this->db->prepare($queryCompra);
            $stmt->execute([$idUsuario]);
            
            $idCompra = $this->db->lastInsertId();

            $queryEstado = "INSERT INTO compraestado (idcompra, idcompraestadotipo, cefechaini, cefechafin) 
                            VALUES (?, 1, NOW(), NULL)";
            $stmtEstado = $this->db->prepare($queryEstado);
            $stmtEstado->execute([$idCompra]);

            $queryItem = "INSERT INTO compraitem (idproducto, idcompra, cicantidad) VALUES (?, ?, ?)";
            $queryStock = "UPDATE producto SET procantstock = procantstock - ? WHERE idproducto = ?";
            
            $stmtItem = $this->db->prepare($queryItem);
            $stmtStock = $this->db->prepare($queryStock);

            foreach ($carrito as $idProducto => $cantidad) {
                $stmtItem->execute([$idProducto, $idCompra, $cantidad]);
                $stmtStock->execute([$cantidad, $idProducto]);
            }

            $this->db->commit();
            return $idCompra; 

        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }


    public function getOrdersByUserId($idUsuario) {
        $query = "SELECT c.idcompra, c.cofecha, cet.cetdescripcion, cet.idcompraestadotipo
                  FROM compra c
                  JOIN compraestado ce ON c.idcompra = ce.idcompra
                  JOIN compraestadotipo cet ON ce.idcompraestadotipo = cet.idcompraestadotipo
                  WHERE c.idusuario = ? AND ce.cefechafin IS NULL
                  ORDER BY c.cofecha DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$idUsuario]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            $order['total_estimado'] = 0;
            
            $qItems = "SELECT idproducto, cicantidad FROM compraitem WHERE idcompra = ?";
            $sItems = $this->db->prepare($qItems);
            $sItems->execute([$order['idcompra']]);
            $items = $sItems->fetchAll();

            foreach ($items as $item) {
                $precio = $this->getFictionalPrice($item['idproducto']);
                $order['total_estimado'] += ($precio * $item['cicantidad']);
            }
        }
        
        return $orders;
    }

    public function getAllOrders() {
        $query = "SELECT c.idcompra, c.cofecha, u.usnombre, u.usmail, 
                         cet.cetdescripcion, cet.idcompraestadotipo
                  FROM compra c
                  JOIN usuario u ON c.idusuario = u.idusuario
                  JOIN compraestado ce ON c.idcompra = ce.idcompra
                  JOIN compraestadotipo cet ON ce.idcompraestadotipo = cet.idcompraestadotipo
                  WHERE ce.cefechafin IS NULL
                  ORDER BY c.cofecha DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            $order['total_estimado'] = 0;
            
            $qItems = "SELECT idproducto, cicantidad FROM compraitem WHERE idcompra = ?";
            $sItems = $this->db->prepare($qItems);
            $sItems->execute([$order['idcompra']]);
            $items = $sItems->fetchAll();

            foreach ($items as $item) {
                $precio = $this->getFictionalPrice($item['idproducto']);
                $order['total_estimado'] += ($precio * $item['cicantidad']);
            }
        }

        return $orders;
    }


    public function cambiarEstado($idCompra, $idNuevoEstado) {
        try {
            $this->db->beginTransaction();

            $queryCerrar = "UPDATE compraestado SET cefechafin = NOW() WHERE idcompra = ? AND cefechafin IS NULL";
            $stmt = $this->db->prepare($queryCerrar);
            $stmt->execute([$idCompra]);

            $queryAbrir = "INSERT INTO compraestado (idcompra, idcompraestadotipo, cefechaini, cefechafin) VALUES (?, ?, NOW(), NULL)";
            $stmt = $this->db->prepare($queryAbrir);
            $stmt->execute([$idCompra, $idNuevoEstado]);

            if ($idNuevoEstado == 4) {
                $qItems = "SELECT idproducto, cicantidad FROM compraitem WHERE idcompra = ?";
                $sItems = $this->db->prepare($qItems);
                $sItems->execute([$idCompra]);
                $items = $sItems->fetchAll();

                $qDevolver = "UPDATE producto SET procantstock = procantstock + ? WHERE idproducto = ?";
                $sDevolver = $this->db->prepare($qDevolver);

                foreach ($items as $item) {
                    $sDevolver->execute([$item['cicantidad'], $item['idproducto']]);
                }
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
    

    public function getOrderDetails($idCompra) {
        // 1. Datos de cabecera (Usuario y Fecha)
        $queryHeader = "SELECT c.idcompra, c.cofecha, u.usnombre, u.usmail
                        FROM compra c
                        JOIN usuario u ON c.idusuario = u.idusuario
                        WHERE c.idcompra = ?";
        $stmt = $this->db->prepare($queryHeader);
        $stmt->execute([$idCompra]);
        $header = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$header) return null;

        $queryItems = "SELECT p.pronombre, ci.cicantidad, ci.idproducto
                       FROM compraitem ci
                       JOIN producto p ON ci.idproducto = p.idproducto
                       WHERE ci.idcompra = ?";
        $stmtItems = $this->db->prepare($queryItems);
        $stmtItems->execute([$idCompra]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        return ['header' => $header, 'items' => $items];
    }
}