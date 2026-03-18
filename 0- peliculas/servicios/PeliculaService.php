<?php

use GuzzleHttp\Client;

require_once __DIR__ . '/../clases/Pelicula.php';

class PeliculaService {

    public function buscarPeliculas($texto_busqueda = "pulp") {

        $client = new Client();

        $response = $client->get('http://www.omdbapi.com/', [
            'query' => [
                's' => $texto_busqueda,
                'apikey' => '169e719d'
            ]
        ]);

        $json = json_decode($response->getBody(), true);

        if ($json["Response"] == "False") {
            return [];
        }

        $peliculas = [];

        foreach ($json["Search"] as $p) {
            $params=array('anio'=>$p["Year"],'titulo'=>$p["Title"],'poster'=>$p["Poster"],'tipo'=>$p["Type"]);
            $peliculas[] = new Pelicula($params);
            

        }

        return $peliculas;
    }

}