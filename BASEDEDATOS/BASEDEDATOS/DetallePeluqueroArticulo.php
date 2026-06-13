<?php

class DetallePeluqueroArticulo {
    
    private $cedula_pk;
    private $art_cod_pk;
    private $det_pel_art_fecha;
    private $det_pel_art_hora;
    private $det_pel_art_estado;


    public function __construct() {
        
    }



    public function getCedulaPk() {
        return $this->cedula_pk;
    }

    public function setCedulaPk($cedula_pk): void {
        $this->cedula_pk = $cedula_pk;
    }

    public function getArtCodPk() {
        return $this->art_cod_pk;
    }

    public function setArtCodPk($art_cod_pk): void {
        $this->art_cod_pk = $art_cod_pk;
    }

    public function getDetPelArtFecha() {
        return $this->det_pel_art_fecha;
    }

    public function setDetPelArtFecha($det_pel_art_fecha): void {
        $this->det_pel_art_fecha = $det_pel_art_fecha;
    }

    public function getDetPelArtHora() {
        return $this->det_pel_art_hora;
    }

    public function setDetPelArtHora($det_pel_art_hora): void {
        $this->det_pel_art_hora = $det_pel_art_hora;
    }

    public function getDetPelArtEstado() {
        return $this->det_pel_art_estado;
    }

    public function setDetPelArtEstado($det_pel_art_estado): void {
        $this->det_pel_art_estado = $det_pel_art_estado;
    }


    public function __toString() {
        return "Peluquero (Cédula): " . $this->cedula_pk . "<br>" . 
               "Artículo (Código): " . $this->art_cod_pk . "<br>" . 
               "Fecha: " . $this->det_pel_art_fecha . "<br>" . 
               "Hora: " . $this->det_pel_art_hora . "<br>" . 
               "Estado: " . $this->det_pel_art_estado;
    }
}