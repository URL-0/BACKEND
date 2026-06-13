<?php

class Conexion {

    private $con;
    private $db = "mysql:host=localhost;dbname=peluqueriabd";
    private $user = "root";
    private $password = "";

    public function __construct() {
        
    }

    public function getConnection() {
        try {

            $this->con = new PDO($this->db, $this->user, $this->password);
            $this->con->exec("set names utf8");

        } catch(PDOException $e) {
            echo "Error de conexion " . $e->getMessage();
        }

        return $this->con;
    }
}