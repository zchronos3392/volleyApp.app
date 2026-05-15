<?php
/**
 * Insertar una nueva Club en la base de datos
 */
//el return sirve para cuando lo llamas desde ANSROID !!!
require('Partido.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
	        $idPartido    = $_POST['idpartido']; 
			$Fecha       = $_POST['fechap']; // debe llevar comillas
			$categoria   = $_POST['icate']; // numero
			$ClubA       = $_POST['iclub']; // numero
			$ClubB       = $_POST['iclubb']; // numero
				$CanchaId    = $_POST['icancha']; // numero			
			$competencia = $_POST['icomp']; // numero
			$ciudad      = $_POST['icity']; // numero
			// LA SEDE VIENE CON MAS DATOS, POR ESO ME QUEDO SOLO CON EL QUE SIRVE, SU ID
			if(isset($_POST['isede']) && $_POST['isede'] != "" )
				$sedeId      =  explode("_",$_POST['isede'])[1] ; // numero
			else
				$sedeId      =  0;
			// LA SEDE VIENE CON MAS DATOS, POR ESO ME QUEDO SOLO CON EL QUE SIRVE, SU ID
			
				$descripcionp = "'".$_POST['descripcionp']."'";
			// agregados en abril 2019
				$tbset      = 0; // numero
				if(isset($_POST['valtbset'])){  $tbset = $_POST['valtbset'];} else { $tbset = 0; };				
				$finset      = 0; // numero
				if(isset($_POST['valfinset'])){  $finset = $_POST['valfinset'];} else { $finset = 0; };							
			// agregados en abril 2019			
			
			$s = $Fecha." ".$_POST['horai'].":00";
				//$date = strtotime($s);
				$HoraIni = $s; // correcto !!!
					$HoraIni = "'".$HoraIni."'";
				$Horafin     = $Fecha." 00:00:00";
					$Horafin   = "'".$Horafin."'";  
			$ClubARes    = $_POST['ResA']; // numero
			$ClubBRes    = $_POST['ResB']; // numero
			
			
			 $setsmax = 0;	
			 if(isset($_POST['SetMaxCat'])){  $smaxCate = $_POST['SetMaxCat'];} else { $smaxCate = 0; };
			 if(isset($_POST['SetMaxComp'])){ $smaxcomp = $_POST['SetMaxComp']; } else { $smaxcomp =0; };

			//  NUEVOS DATOS AGREGADOS
				$idclubSede = 0;
				if(isset($_POST['IDClubSede'])){  $idclubSede = $_POST['IDClubSede'];};
				if($idclubSede == '') $idclubSede = 0;
				$estadoID = 0;
				if(isset($_POST['estadoID'])){  $estadoID = $_POST['estadoID']; };
			//  NUEVOS DATOS AGREGADOS			 
			// ejemplo:	SetMaxCat=3 - SetMaxComp=0
			
	        if(  ($smaxcomp > 0) && ($smaxCate >0)  ) { $setsmax = $smaxcomp;};
    	    if(  ($smaxcomp == 0) && ($smaxCate > 0) ) { $setsmax = $smaxCate;};
        	if(  ($smaxcomp > 0) && ($smaxCate == 0) ){  $setsmax = $smaxcomp;};
			
			$transmisionLinx = getYoutubeId($_POST['transmisionLinx']);    
			
    // Insertar partido
        		$Fecha = "'".$Fecha."'";
	//echo " Partido::actualiza($idPartido,$Fecha      ,$categoria,$ClubA,$ClubB,$CanchaId,$competencia,$sedeId,$ciudad,$HoraIni              ,$Horafin             ,$ClubARes,$ClubBRes,$setsmax,$tbset,$finset,$descripcionp,$idclubSede,$estadoID); <br>";
	$retorno = Partido::actualiza($idPartido,$Fecha,$categoria,$ClubA,$ClubB,$CanchaId,$competencia,$sedeId,$ciudad,$HoraIni,$Horafin,$ClubARes,$ClubBRes,$setsmax,$tbset,$finset,$descripcionp,$idclubSede,$estadoID);

	$retorno2 = Partido::actualizaLinx($idPartido,$Fecha,$transmisionLinx);
	
	
    if ($retorno) {
        // C�digo de �xito
        echo(json_encode(array('estado' => '1','mensaje' => 'Creaci�n exitosa')));
    } else {
        // C�digo de falla
		echo $retorno;
    }

}
else{

if($_SERVER['REQUEST_METHOD'] == 'GET') {
	$idPartido    = $_GET['idpartido']; 
	$Fecha       = $_GET['fechap']; // debe llevar comillas
	$categoria   = $_GET['icate']; // numero
	$ClubA       = $_GET['iclub']; // numero
	$ClubB       = $_GET['iclubb']; // numero
		$CanchaId    = $_GET['icancha']; // numero			
	$competencia = $_GET['icomp']; // numero
	$ciudad      = $_GET['icity']; // numero
	// LA SEDE VIENE CON MAS DATOS, POR ESO ME QUEDO SOLO CON EL QUE SIRVE, SU ID
	if(isset($_GET['isede']) && $_GET['isede'] != "" )
		$sedeId      =  explode("_",$_GET['isede'])[1] ; // numero
	else
		$sedeId      =  0;
	// LA SEDE VIENE CON MAS DATOS, POR ESO ME QUEDO SOLO CON EL QUE SIRVE, SU ID
	
		$descripcionp = "'".$_GET['descripcionp']."'";
	// agregados en abril 2019
		$tbset      = 0; // numero
		if(isset($_GET['valtbset'])){  $tbset = $_GET['valtbset'];} else { $tbset = 0; };				
		$finset      = 0; // numero
		if(isset($_GET['valfinset'])){  $finset = $_GET['valfinset'];} else { $finset = 0; };							
	// agregados en abril 2019			
	
	$s = $Fecha." ".$_GET['horai'].":00";
		//$date = strtotime($s);
		$HoraIni = $s; // correcto !!!
			$HoraIni = "'".$HoraIni."'";
		$Horafin     = $Fecha." 00:00:00";
			$Horafin   = "'".$Horafin."'";  
	$ClubARes    = $_GET['ResA']; // numero
	$ClubBRes    = $_GET['ResB']; // numero
	
	
	 $setsmax = 0;	
	 if(isset($_GET['SetMaxCat'])){  $smaxCate = $_GET['SetMaxCat'];} else { $smaxCate = 0; };
	 if(isset($_GET['SetMaxComp'])){ $smaxcomp = $_GET['SetMaxComp']; } else { $smaxcomp =0; };

	//  NUEVOS DATOS AGREGADOS
		$idclubSede = 0;
		if(isset($_GET['IDClubSede'])){  $idclubSede = $_GET['IDClubSede'];};
		if($idclubSede == '') $idclubSede = 0;

		$estadoID = 0;
		if(isset($_GET['estadoID'])){  $estadoID = $_GET['estadoID']; };
	//  NUEVOS DATOS AGREGADOS			 
	// ejemplo:	SetMaxCat=3 - SetMaxComp=0
	
	if(  ($smaxcomp > 0) && ($smaxCate >0)  ) { $setsmax = $smaxcomp;};
	if(  ($smaxcomp == 0) && ($smaxCate > 0) ) { $setsmax = $smaxCate;};
	if(  ($smaxcomp > 0) && ($smaxCate == 0) ){  $setsmax = $smaxcomp;};
	
	$transmisionLinx = getYoutubeId($_GET['transmisionLinx']);    
	
// Insertar partido
		$Fecha = "'".$Fecha."'";	 
			echo " Partido::actualiza(idPartido,Fecha,categoria,ClubA,ClubB,CanchaId,competencia,sedeId,ciudad,HoraIni,Horafin,ClubARes,ClubBRes,setsmax,tbset,finset,descripcionp,idclubSede,estadoID); ";
			echo " Partido::actualiza($idPartido,$Fecha,$categoria,$ClubA,$ClubB,$CanchaId,$competencia,$sedeId,$ciudad,$HoraIni,$Horafin,$ClubARes,$ClubBRes,$setsmax,$tbset,$finset,$descripcionp,$idclubSede,$estadoID); ";
		}//fin del IF IS GET
} // FIN DEL ELSE IS POST

// Función robusta para extraer el videoId de varias variantes de URL de YouTube
function getYoutubeId($url) {
    if (!$url) return null;
    // Limpiamos espacios
    $url = trim($url);

    // Si ya es un ID puro (ej: FRxzt4dwMD0)
    if (preg_match('/^[a-zA-Z0-9_-]{6,}$/', $url)) return $url;

    // patrones comunes
    $patterns = [
        '/youtu\.be\/([a-zA-Z0-9_-]{6,})/',                // youtu.be/ID
        '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{6,})/',    // watch?v=ID
        '/youtube\.com\/embed\/([a-zA-Z0-9_-]{6,})/',      // embed/ID
        '/youtube\.com\/v\/([a-zA-Z0-9_-]{6,})/',          // /v/ID
        '/\/live\/([a-zA-Z0-9_-]{6,})/',                   // /live/ID
        '/v=([a-zA-Z0-9_-]{6,})/',                         // v=ID (por si queda en querystring)
    ];
    foreach ($patterns as $pat) {
        if (preg_match($pat, $url, $m)) return $m[1];
    }

    // como último recurso, parseamos querystring y buscamos 'v'
    $parts = parse_url($url);
    if (isset($parts['query'])) {
        parse_str($parts['query'], $qs);
        if (!empty($qs['v'])) return $qs['v'];
    }

    return null;
}
?>