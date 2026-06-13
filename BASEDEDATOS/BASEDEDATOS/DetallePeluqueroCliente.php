<?php

class DetallePeluqueroCliente {
    
    private $cedula_pk;
    private $cli_cedula_pk;
    private $det_pel_cli_fecha;
    private $det_pel_cli_hora;
    private $servicio_pk;

    public function __construct() {
    }


    public function getCedulaPk() {
        return $this->cedula_pk;
    }

    public function setCedulaPk($cedula_pk): void {
        $this->cedula_pk = $cedula_pk;
    }

    public function getCliCedulaPk() {
        return $this->cli_cedula_pk;
    }

    public function setCliCedulaPk($cli_cedula_pk): void {
        $this->cli_cedula_pk = $cli_cedula_pk;
    }

    public function getDetPelCliFecha() {
        return $this->det_pel_cli_fecha;
    }

    public function setDetPelCliFecha($det_pel_cli_fecha): void {
        $this->det_pel_cli_fecha = $det_pel_cli_fecha;
    }

    public function getDetPelCliHora() {
        return $this->det_pel_cli_hora;
    }

    public function setDetPelCliHora($det_pel_cli_hora): void {
        $this->det_pel_cli_hora = $det_pel_cli_hora;
    }

    public function getServicioPk() {
        return $this->servicio_pk;
    }

    public function setServicioPk($servicio_pk): void {
        $this->servicio_pk = $servicio_pk;
    }

    public function __toString() {
        return "Cédula Peluquero: " . $this->cedula_pk . "<br>" . 
               "Cédula Cliente: " . $this->cli_cedula_pk . "<br>" . 
               "Fecha Cita: " . $this->det_pel_cli_fecha . "<br>" . 
               "Hora Cita: " . $this->det_pel_cli_hora . "<br>" . 
               "ID Servicio: " . $this->servicio_pk;
    }
}