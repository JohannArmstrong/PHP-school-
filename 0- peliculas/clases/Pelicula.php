<?php
class Pelicula{
	
	private $anio;
	private $titulo;
	private $poster;

	
	public function __construct( $params = NULL ){
		if(isset($params)){
            foreach ($params as $key => $value) {
                $this->$key=$value;
            }    
        	
		}
	}

	public function setAnio($anio){
		$this->anio = $anio;
	}
	public function setTitulo($titulo){
		$this->titulo = $titulo;
	}
	public function setPoster($poster){
		$this->poster = $poster;
	}

	public function getAnio(){
		return $this->anio;
	}
	public function getTitulo(){
		return $this->titulo;
	}
	public function getPoster(){
		return $this->poster;
	}
}
