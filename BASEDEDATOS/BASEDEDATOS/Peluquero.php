<?php

class Peluquero {

    private $cedula;
    private $pel_nom;
    private $pel_edad;
    private $pel_direc;
    private $pel_tel;

    public function __construct() {
        
    }

    public function getCedula() {
        return $this->cedula;
    }

    public function setCedula($cedula): void {
        $this->cedula = $cedula;
    }

    public function getPelNom() {
        return $this->pel_nom;
    }

    public function setPelNom($pel_nom): void {
        $this->pel_nom = $pel_nom;
    }

    public function getPelEdad() {
        return $this->pel_edad;
    }

    public function setPelEdad($pel_edad): void {
        $this->pel_edad = $pel_edad;
    }

    public function getPelDirec() {
        return $this->pel_direc;
    }

    public function setPelDirec($pel_direc): void {
        $this->pel_direc = $pel_direc;
    }

    public function getPelTel() {
        return $this->pel_tel;
    }

    public function setPelTel($pel_tel): void {
        $this->pel_tel = $pel_tel;
    }

    // Método mágico adaptado a los campos del peluquero
    public function __toString() {
        return "Cédula: " . $this->cedula . "<br>" . 
               "Nombre Completo: " . $this->pel_nom . "<br>" . 
               "Edad: " . $this->pel_edad . " años<br>" . 
               "Dirección: " . $this->pel_direc . "<br>" . 
               "Teléfono: " . ($this->pel_tel ?? 'Sin número');
    }
}