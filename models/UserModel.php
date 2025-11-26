<?php
require_once __DIR__ . "/User.php";
require_once __DIR__ . "/../config/DataBase.php";

class UserModel {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // ==============================================================
    // 1. AUTENTICACIÓN Y PERFIL
    // ==============================================================

    public function getByEmail($email) {
        $query = "SELECT * FROM usuario WHERE usmail = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row) return null;

        // Mapeo a Objeto User
        $user = new User();
        $user->setId($row["idusuario"]);
        $user->setNombre($row["usnombre"]);
        $user->setMail($row["usmail"]);
        $user->setPass($row["uspass"]); // Hash
        return $user;
    }

    public function create(User $user) {
        $query = "INSERT INTO usuario (usnombre, usmail, uspass, usdeshabilitado) VALUES (?, ?, ?, 0)";
        $stmt = $this->db->prepare($query);
        
        try {
            $stmt->execute([$user->getNombre(), $user->getMail(), $user->getPass()]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($id, $nombre, $email, $password = null) {
        if ($password) {
            $query = "UPDATE usuario SET usnombre = ?, usmail = ?, uspass = ? WHERE idusuario = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([$nombre, $email, $password, $id]);
        } else {
            $query = "UPDATE usuario SET usnombre = ?, usmail = ? WHERE idusuario = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([$nombre, $email, $id]);
        }
    }

    // ==============================================================
    // 2. GESTIÓN DE ROLES
    // ==============================================================

    public function asignarRol($idUsuario, $idRol) {
        $query = "INSERT INTO usuariorol (idusuario, idrol) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$idUsuario, $idRol]);
    }

    public function updateRole($idUsuario, $idNuevoRol) {
        // Borrar anteriores y poner nuevo (simplificado)
        $del = "DELETE FROM usuariorol WHERE idusuario = ?";
        $stmtDel = $this->db->prepare($del);
        $stmtDel->execute([$idUsuario]);

        return $this->asignarRol($idUsuario, $idNuevoRol);
    }

    // ==============================================================
    // 3. ADMINISTRACIÓN (ABM)
    // ==============================================================

    public function getAllUsers() {
        $query = "SELECT u.idusuario, u.usnombre, u.usmail, u.usdeshabilitado, r.rodescripcion, r.idrol
                  FROM usuario u
                  LEFT JOIN usuariorol ur ON u.idusuario = ur.idusuario
                  LEFT JOIN rol r ON ur.idrol = r.idrol
                  ORDER BY u.idusuario ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleActive($idUsuario, $estadoActual) {
        // Si estadoActual es 0 (activo), lo pasamos a fecha actual (baja). Si no, a NULL (alta).
        if ($estadoActual == 0) {
            $query = "UPDATE usuario SET usdeshabilitado = NOW() WHERE idusuario = ?";
        } else {
            $query = "UPDATE usuario SET usdeshabilitado = NULL WHERE idusuario = ?";
        }
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$idUsuario]);
    }
}