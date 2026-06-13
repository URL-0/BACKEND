<?php

class Servicio {

    private $servicio_pk;
    private $serv_nombre;
    private $serv_precio;

    public function __construct() {
        
    }

    public function getServicioPk() {
        return $this->servicio_pk;
    }

    public function setServicioPk($servicio_pk): void {
        $this->servicio_pk = $servicio_pk;
    }

    public function getServNombre() {
        return $this->serv_nombre;
    }

    public function setServNombre($serv_nombre): void {
        $this->serv_nombre = $serv_nombre;
    }

    public function getServPrecio() {
        return $this->serv_precio;
    }

    public function setServPrecio($serv_precio): void {
        $this->serv_precio = $serv_precio;
    }

    public function __toString() {
        return "ID de Servicio: " . $this->servicio_pk . "<br>" . 
               "Nombre del Servicio: " . $this->serv_nombre . "<br>" . 
               "Precio: S/. " . number_format($this->serv_precio, 2);
    }
}