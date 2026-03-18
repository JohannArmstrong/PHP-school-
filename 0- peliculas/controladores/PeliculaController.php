<?php

require_once 'servicios/PeliculaService.php';

class PeliculaController {

    private $service;

    public function __construct() {
        $this->service = new PeliculaService();
    }

    public function listado() {

        $texto = "garfield";
        
        if (isset($_POST["txtbuscar"]) && $_POST["txtbuscar"] != "") {
            $texto = $_POST["txtbuscar"];
        }

        return $this->service->buscarPeliculas($texto);
    }

}