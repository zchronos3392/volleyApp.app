<?php
//el return sirve para cuando lo llamas desde ANSROID !!!
require('Partido.php');

if($_SERVER['REQUEST_METHOD'] == 'GET') {

            $idPartido       = $_GET['idpartido'];
            $Fecha           = $_GET['fechas']; // debe llevar comillas
            $strFecha = "'".$Fecha."'";
            $transmisionLinx = getYoutubeId($_GET['transmisionLinx']);    
            $retorno = Partido::actualizaLinx($idPartido,$strFecha,$transmisionLinx);
    
        };	
        
 //   }
    if ($retorno) {
        // Codigo de exito
        echo(json_encode(array('estado' => '1','mensaje' => 'Creaci�n exitosa')));
    } else {
        // Codigo de falla
		echo $retorno;
    }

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