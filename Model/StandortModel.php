<?php

namespace Blog\Model;

use PDOException;

class StandortModel extends Database {

    public function getStandorte() {
        $pdo = $this->linkDB();
        $sql = "SELECT * from standort ORDER BY ort;";
        
        try {
            $sth = $pdo->prepare($sql);
            $sth->execute();
            return $sth->fetchAll(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            new \Blog\Library\ErrorMsg("Fehler beim Lesen der Daten.", $e);
            die;
        }
    }
}