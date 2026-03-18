<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', 1);
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../servicios/PeliculaService.php';
require_once __DIR__ . '/../clases/Pelicula.php';


class PeliculaServiceTest extends UnitTestCase {

    function test_busqueda_devuelve_array() {

        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        $this->assertTrue(is_array($resultado));

    }

    function test_busqueda_devuelve_objetos() {

        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        $this->assertTrue($resultado[0] instanceof Pelicula);

    }
    function test_busqueda_matrix_tiene_resultados() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("matrix");

        $this->assertTrue(count($resultado) > 0);
    }

    function test_primera_pelicula_tiene_titulo() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que el titulo de la primera película no esté vacío

        $this->assertTrue(true);
    }

    function test_primera_pelicula_tiene_anio() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que el anio de la primera película no esté vacío

        $this->assertTrue(true);
    }

    function test_primera_pelicula_tiene_imdbId() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que imdbId de la primera película no esté vacío

        $this->assertTrue(true);
    }

    function test_primera_pelicula_tiene_tipo() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que tipo de la primera película no esté vacío

        $this->assertTrue(true);
    }

    function test_busqueda_inexistente_devuelve_vacio() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("asdfghjklqwerty123");

        $this->assertEqual(count($resultado), 0);
    }

    function test_todas_las_peliculas_tienen_titulo() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("batman");

        // COMPLETAR:
        // recorrer con foreach y verificar que todas tengan titulo

        $this->assertTrue(true);
    }

    function test_todas_las_peliculas_tienen_imdbId() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("batman");

        // COMPLETAR:
        // recorrer con foreach y verificar que todas tengan imdbId

        $this->assertTrue(true);
    }

    function test_alguna_pelicula_contiene_matrix_en_el_titulo() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("matrix");

        // COMPLETAR:
        // verificar que al menos una película tenga "Matrix" en el título

        $this->assertTrue(true);
    }

    function test_alguna_pelicula_es_de_1994() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que al menos una película tenga anio igual a 1994

        $this->assertTrue(true);
    }

    function test_no_hay_mas_de_10_resultados() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("star");

        // COMPLETAR:
        // verificar que la cantidad de resultados sea menor o igual a 10

        $this->assertTrue(true);
    }

    function test_titulo_de_la_primera_pelicula_es_string() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que titulo sea de tipo string

        $this->assertTrue(true);
    }

    function test_anio_de_la_primera_pelicula_es_string() {
        $service = new PeliculaService();
        $resultado = $service->buscarPeliculas("pulp");

        // COMPLETAR:
        // verificar que anio sea de tipo string

        $this->assertTrue(true);
    }

}


// Runner
$test = new TestSuite('PeliculaService');
$test->add(new PeliculaServiceTest());

$reporter = new HtmlReporter();
$test->run($reporter);