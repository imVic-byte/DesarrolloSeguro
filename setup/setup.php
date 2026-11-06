<?php

function conectar()
{
    mysqli_report(MYSQLI_REPORT_OFF);
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $name = getenv('DB_NAME') ?: 'pnk_security';
    $port = (int)(getenv('DB_PORT') ?: 3306);

    try {
        $con = @mysqli_connect($host, $user, $pass, $name, $port);
    } catch (\Throwable $e) {
        $con = false;
    }

    if (!$con) {
        error_log("Fallo de conexión a BD [" . mysqli_connect_errno() . "]: " . mysqli_connect_error());
        http_response_code(503);
        die("<h2>Servicio temporalmente no disponible</h2><p>No se pudo establecer conexión con la base de datos en: <strong>" . htmlspecialchars($host) . "</strong>. Verifique las variables de entorno de RDS y el Security Group.</p>");
    }

    mysqli_set_charset($con, 'utf8');
    return $con;
}

function quitarespacios($titulo)
{
    $titulo =str_replace(" ", "", $titulo);
    $cadena =str_replace("ñ", "", $titulo);
    $cadena =str_replace("Ñ", "", $cadena);
    return $cadena;
}

function moneda_chilena($numero){
    $numero = (string)$numero;
    $puntos = floor((strlen($numero)-1)/3);
    $tmp = "";
    $pos = 1;
    for($i=strlen($numero)-1; $i>=0; $i--){
    $tmp = $tmp.substr($numero, $i, 1);
    if($pos%3==0 && $pos!=strlen($numero))
    $tmp = $tmp.".";
    $pos = $pos + 1;
    }
    $formateado = "$ ".strrev($tmp);
    return $formateado;
    }

?>