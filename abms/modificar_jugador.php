<?php
/**
 * Insertar una nueva Club en la base de datos
 */
//el return sirve para cuando lo llamas desde ANSROID !!!
require 'Jugador.php';
require 'JugadorPuestos.php';
require_once 'JugadorPartidoCab.php';



if ($_SERVER['REQUEST_METHOD'] == 'GET') {
	// llega por parametros GET
	// 	idpartido: "1"
	// 	fechapartido: "2025-03-29"
	// 	icategoriajugador: 19 CATEGORIA DEL PARTIDO
	// 	iclubescab: 83
	// 	unJugador: 274
	// 	unanio: 2025
	// 	nombre: "Cipriano"
	// 	remera: "30"
	// llega por parametros GET

	$idpartido = $_GET["idpartido"];
	$fecha = $_GET["fechapartido"];
	$iclubescab = $_GET["iclubescab"]; //iclubescab: 1
	$icategoriajugador = $_GET["icategoriajugador"]; //icategoriajugador: 2

	$idjugador  = $_GET["unJugador"];
	$ianio = 0;
		$ianio   = $_GET["unanio"];
	$nombre = $_GET["nombre"]; //se agregan los '' en la consulta

	$remeraNumero = $_GET["remera"]; //12-11-2025
	


//CLAVE DE LA TABLA: 		
//	ianio = 2021
//	idjugador = 97
//	iclubescab = 83
    //	nombreJugador = Leo //   	nombre='$nombre',
    //	icategoriajugador = 15    //	categoria=$categoria ".
    //	edadJugador = 1000 //    edad=$edad,
    //  numero=$numero, lo traigo igual aunque no cambie mas...
	$retorno = jugador::updateSimple($nombre,$ianio,$iclubescab,$idjugador );
	//print_r($retorno);

	$retorno = partjugCab::updateRemeraEnJuegoCab($idpartido,$fecha,$iclubescab,$icategoriajugador,$idjugador,$remeraNumero );
	//print_r($retorno);
	//echo $retorno;

	if($retorno)
	    {
	        $datos["estado"] = 1;
	        $datos["Mensaje"] = "Se actualizo Nombre con $nombre y Remera con $remeraNumero";//es un array
	            echo json_encode($datos);
        }
	else
	{
        $datos["estado"] = 0;
        $datos["Mensaje"] = $retorno['error'];
            echo json_encode($datos);

	}	
    

}

?>
