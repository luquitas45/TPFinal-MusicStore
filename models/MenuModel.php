<?php
require_once __DIR__ . "/../config/DataBase.php";

class MenuModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }


    public function getMenuForRoles($roles) {
        if (empty($roles)) return [];

        $roleIds = array_map(function($rol) {
            return $rol['idrol'];
        }, $roles);
        
        $idsString = implode(',', $roleIds);

        $query = "SELECT DISTINCT m.* FROM menu m
                  JOIN menurol mr ON m.idmenu = mr.idmenu
                  WHERE mr.idrol IN ($idsString)
                  AND m.medeshabilitado IS NULL
                  ORDER BY m.idmenu ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}