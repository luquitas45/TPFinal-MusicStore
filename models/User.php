<?php

class User {
    private $idusuario;
    private $usnombre;
    private $usmail;
    private $uspass;
    private $roles = [];

    public function __construct() {
    }

    public function setId($id) { $this->idusuario = $id; }
    public function setNombre($nombre) { $this->usnombre = $nombre; }
    public function setMail($mail) { $this->usmail = $mail; }
    public function setPass($pass) { $this->uspass = $pass; }
    public function setRoles($roles) { $this->roles = $roles; }

    // Getter
    public function getId() { return $this->idusuario; }
    public function getNombre() { return $this->usnombre; }
    public function getMail() { return $this->usmail; }
    public function getPass() { return $this->uspass; }
    public function getRoles() { return $this->roles; }

    public function loadRoles($db) {
        $query = "SELECT r.idrol, r.rodescripcion 
                  FROM rol r 
                  INNER JOIN usuariorol ur ON r.idrol = ur.idrol 
                  WHERE ur.idusuario = ?";
        
        $stmt = $db->prepare($query);
        $stmt->execute([$this->idusuario]);
        
        $this->roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}