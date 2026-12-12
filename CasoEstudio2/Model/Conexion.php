<?php

function Conectar()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    return new mysqli("127.0.0.1:3307","root","","CasoEstudioMN");
}

function Cerrar($context)
{
    $context->close();
}



