<?php

class Cliente {

    private $cli_cedula;
    private $cli_nom;
    private $cli_cat;
    private $cli_tel; 

    public function __construct() {
        
    }

    public function getCliCedula() {
        return $this->cli_cedula;
    }

    public function setCliCedula($cli_cedula): void {
        $this->cli_cedula = $cli_cedula;
    }

    public function getCliNom() {
        return $this->cli_nom;
    }

    public function setCliNom($cli_nom): void {
        $this->cli_nom = $cli_nom;
    }

    public function getCliCat() {
        return $this->cli_cat;
    }

    public function setCliCat($cli_cat): void {
        $this->cli_cat = $cli_cat;
    }

    public function getCliTel() {
        return $this->cli_tel;
    }

    public function setCliTel($cli_tel): void {
        $this->cli_tel = $cli_tel;
    }

    // Tu función __toString adaptada a los campos de la peluquería
    public function __toString() {
        return "Cédula: " . $this->cli_cedula . "<br>" . 
               "Nombre: " . $this->cli_nom . "<br>" . 
               "Categoría: " . $this->cli_cat . "<br>" . 
               "Teléfono: " . $this->cli_tel;
    }
}