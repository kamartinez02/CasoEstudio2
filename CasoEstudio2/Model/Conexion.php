<?php
function AbrirConexion() {
    $server = "127.0.0.1";
    $user = "root";
    $password = "";
    $database = "CasoEstudioMN";
    $port = "3307";

    $conexion = mysqli_connect($server, $user, $password, $database, $port);

    if (!$conexion) {
        die("Error de conexión a la base de datos: " . mysqli_connect_error());
    }

    return $conexion;
}

function CerrarConexion($conexion) {
    mysqli_close($conexion);
}
?>