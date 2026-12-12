<?php
include_once __DIR__ . '/../Model/CasasModel.php';

function ConsultarCasas()
{
    return ConsultarCasasModel();
}

function ConsultarCasasDisponibles()
{
    return ObtenerCasasDisponiblesModel();
}

if (isset($_POST['btnAlquilar'])) {
    $casaSeleccionada = $_POST['IdCasa'] ?? '';
    $usuario = $_POST['UsuarioAlquiler'] ?? '';

    if (is_string($casaSeleccionada) && is_string($usuario)) {
        $idCasa = (int) $casaSeleccionada;
        $usuario = trim($usuario);

        if ($idCasa > 0 && (string) $idCasa === $casaSeleccionada && $usuario !== ''
            && AlquilarCasaModel($idCasa, $usuario)) {
            header('Location: ../View/Casas/ConsultarCasas.php?exito=1');
            exit();
        }
    }

    header('Location: ../View/Casas/AlquilarCasa.php?error=1');
    exit();
}