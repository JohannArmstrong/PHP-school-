<?php
ini_set("display_errors",1);
// Enable all errors except notices and deprecation warnings
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED); 
require_once 'vendor/autoload.php';
require_once 'controladores/PeliculaController.php';
$pelicula_ctrl= new PeliculaController();
$films=$pelicula_ctrl->listado();
?>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<title>Listado de Películas</title>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.2/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">
		<style>
		.container {
		  padding: 2rem 0rem;
		}

		h4 {
		  margin: 2rem 0rem 1rem;
		}

		.table-image td, .table-image th {
		  vertical-align: middle;
		}
		</style>
	</head>
	<body>
		<div class="container">
			<div class="row">
				<form method="POST" action="">
				  <div class="form-group">
				    <label for="exampleInputEmail1">Buscar</label>
				    <input type="text" class="form-control" id="txtbuscar" name="txtbuscar" placeholder="Ingresa el título">
				  </div>
				  <button type="submit" class="btn btn-primary">Buscar</button>
				</form>
			</div>
			<div class="row">
				<div class="col-12">
					<table class="table table-image">
						<thead>
							<tr>
							<th scope="col">Año</th>
							<th scope="col">Póster</th>
							<th scope="col">Título</th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ($films as $pelicula) {
								
							?>	
							<tr>
								<td><?php echo $pelicula->getAnio();?></td>
								<td><?php echo $pelicula->getTitulo();?></td>
								<td class="w-25">
									<img src="<?php echo $pelicula->getPoster();?>" class="img-fluid img-thumbnail" alt="<?php echo $pelicula->getTitulo();?>">
								</td>
								
							</tr>
							<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</body>
</html>

