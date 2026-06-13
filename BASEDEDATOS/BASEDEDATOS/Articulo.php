<?php

class Articulo {

    private $art_cod;
    private $art_nom;
    private $art_cant;

    public function __construct() {
        
    }

    public function getArtCod() {
        return $this->art_cod;
    }

    public function setArtCod($art_cod): void {
        $this->art_cod = $art_cod;
    }

    public function getArtNom() {
        return $this->art_nom;
    }

    public function setArtNom($art_nom): void {
        $this->art_nom = $art_nom;
    }

    public function getArtCant() {
        return $this->art_cant;
    }

    public function setArtCant($art_cant): void {
        $this->art_cant = $art_cant;
    }

    // Método mágico adaptado a los campos del artículo
    public function __toString() {
        return "Código de Artículo: " . $this->art_cod . "<br>" . 
               "Nombre del Artículo: " . $this->art_nom . "<br>" . 
               "Cantidad en Stock: " . $this->art_cant;
    }
}