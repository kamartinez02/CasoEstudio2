<?php
require_once __DIR__ . '/Conexion.php';

/** Libera el resultado del CALL y los resultados adicionales que deja MySQL. */
function LimpiarResultadosCasas($conexion, $resultadoActual = null)
{
    if ($resultadoActual instanceof mysqli_result) {
        $resultadoActual->free();
    }

    while ($conexion->more_results()) {
        if (!$conexion->next_result()) {
            break;
        }

        $resultado = $conexion->store_result();
        if ($resultado instanceof mysqli_result) {
            $resultado->free();
        }
    }
}

function ConsultarCasasModel()
{
    $conexion = Conectar();
    $resultado = null;

    try {
        $resultado = $conexion->query('CALL sp_ConsultarCasas()');
        return $resultado instanceof mysqli_result
            ? $resultado->fetch_all(MYSQLI_ASSOC)
            : [];
    } finally {
        LimpiarResultadosCasas($conexion, $resultado);
        Cerrar($conexion);
    }
}

function ObtenerCasasDisponiblesModel()
{
    $conexion = Conectar();
    $resultado = null;

    try {
        $resultado = $conexion->query('CALL sp_ObtenerCasasDisponibles()');
        return $resultado instanceof mysqli_result
            ? $resultado->fetch_all(MYSQLI_ASSOC)
            : [];
    } finally {
        LimpiarResultadosCasas($conexion, $resultado);
        Cerrar($conexion);
    }
}

function AlquilarCasaModel($idCasa, $usuarioAlquiler)
{
    $conexion = Conectar();
    $sentencia = null;

    try {
        $sentencia = $conexion->prepare('CALL sp_AlquilarCasa(?, ?)');
        $sentencia->bind_param('is', $idCasa, $usuarioAlquiler);
        $ejecutado = $sentencia->execute();

        // Cada resultado debe consumirse antes de cerrar la sentencia/conexión.
        do {
            $sentencia->store_result();
            $sentencia->free_result();
        } while ($sentencia->more_results() && $sentencia->next_result());

        $sentencia->close();
        $sentencia = null;
        return $ejecutado;
    } finally {
        if ($sentencia !== null) {
            $sentencia->close();
        }
        LimpiarResultadosCasas($conexion);
        Cerrar($conexion);
    }
}
?>
