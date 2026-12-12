<?php
include_once '../layoutInterno.php';

// Obtener únicamente las casas no alquiladas. No se quien es pero meta los datos ud JAJAJAJA.
//$casasDisponibles = ConsultarCasasDisponibles();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Alquilar Casa - Gestión Casas</title>
    <?php IncludeCSS(); ?>

    <style>
        .titulo-seccion {
            color: #1e293b;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .subtitulo-seccion {
            color: #64748b;
            font-size: 0.92rem;
        }

        .btn-ambar {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #1e293b;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.35rem;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-ambar:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-volver {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-volver:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }

        .card-casas {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .card-casas-header {
            background-color: #1e293b;
            color: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 3px solid #f59e0b;
        }

        .form-label-casas {
            color: #1e293b;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.45rem;
        }

        .input-casas,
        .select-casas {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px;
            padding: 0.65rem 0.95rem;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-casas:focus,
        .select-casas:focus {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.2) !important;
        }

        .input-casas[readonly] {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            border-color: #e2e8f0 !important;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <?php MostrarSidebar(); ?>
    <?php MostrarHeader(); ?>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">

                    <div class="mb-4">
                        <h3 class="titulo-seccion mb-1">Alquiler de Propiedades</h3>
                        <p class="subtitulo-seccion mb-0">Complete los datos para asignar una casa disponible a un usuario.</p>
                    </div>

                    <div class="card card-casas">
                        <div class="card-casas-header d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="mb-0 fw-bold text-white">
                                    <i class="mdi mdi-key-variant me-2" style="color: #f59e0b;"></i>Alquilar Casa
                                </h5>
                            </div>
                            <span class="badge rounded-pill" style="background-color: rgba(245, 158, 11, 0.2); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.4);">
                                Nuevo Registro
                            </span>
                        </div>

                        <div class="card-body p-4">

                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert alert-danger rounded-3 border-0 shadow-sm" role="alert">
                                    <i class="mdi mdi-alert-circle-outline me-1"></i>
                                    No se pudo procesar el alquiler. Verifique los datos ingresados.
                                </div>
                            <?php endif; ?>

                            <form id="formAlquilarCasa" action="../../Controller/CasaController.php" method="POST" novalidate>
                                <input type="hidden" name="accion" value="alquilar">

                                <div class="mb-3">
                                    <label for="IdCasa" class="form-label form-label-casas">
                                        Casa a Alquilar <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select select-casas" id="IdCasa" name="IdCasa" required>
                                        <option value="" data-precio="" selected disabled>-- Seleccione una casa --</option>
                                        <?php if (!empty($casasDisponibles)): ?>
                                            <?php foreach ($casasDisponibles as $casa): ?>
                                                <option value="<?= htmlspecialchars($casa['IdCasa']) ?>"
                                                        data-precio="<?= htmlspecialchars($casa['PrecioCasa']) ?>">
                                                    <?= htmlspecialchars($casa['DescripcionCasa']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div class="invalid-feedback">
                                        Debe seleccionar una casa disponible.
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="PrecioCasa" class="form-label form-label-casas">Precio Mensual</label>
                                    <input type="text" class="form-control input-casas" id="PrecioCasa" name="PrecioCasa"
                                           placeholder="Seleccione una casa para ver el precio" readonly>
                                </div>

                                <div class="mb-4">
                                    <label for="UsuarioAlquiler" class="form-label form-label-casas">
                                        Usuario que Alquila <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control input-casas" id="UsuarioAlquiler" name="UsuarioAlquiler"
                                           placeholder="Ingrese el nombre del usuario" maxlength="100" required>
                                    <div class="invalid-feedback" id="errorUsuario">
                                        El nombre del usuario es obligatorio (mínimo 3 caracteres).
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <a href="consultarCasas.php" class="btn btn-volver">
                                        <i class="mdi mdi-arrow-left me-1"></i>Volver
                                    </a>
                                    <button type="submit" name="btnAlquilar" id="btnAlquilar" class="btn btn-ambar">
                                        <i class="mdi mdi-check-circle-outline me-1"></i>Alquilar
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php MostrarFooter(); ?>
    </div>
    </div> 
    </div> 

    <?php IncludeJS(); ?>
    <script src="../assets/js/alquilarCasa.js"></script>
</body>
</html>