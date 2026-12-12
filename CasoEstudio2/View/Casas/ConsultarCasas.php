<?php
include_once '../layoutInterno.php';
?>
<!DOCTYPE html>
<html lang="es">
<?php IncludeCSS(); ?>

<body>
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
        padding: 0.55rem 1.2rem;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.25);
        transition: all 0.2s ease;
    }

    .btn-ambar:hover {
        background-color: #d97706;
        border-color: #d97706;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .card-casas {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .tabla-casas {
        margin-bottom: 0;
    }

    .tabla-casas thead th {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.25rem;
        border: none;
    }

    .tabla-casas tbody td {
        padding: 1rem 1.25rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .tabla-casas tbody tr:hover {
        background-color: #fffbeb;
    }

    .precio-texto {
        font-weight: 700;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }

    .badge-disponible {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 600;
        padding: 0.45em 0.85em;
        border-radius: 50rem;
    }

    .badge-reservada {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-weight: 600;
        padding: 0.45em 0.85em;
        border-radius: 50rem;
    }

    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
        color: #64748b;
    }

    .empty-state i {
        font-size: 2.5rem;
        color: #f59e0b;
        margin-bottom: 0.75rem;
        display: block;
    }
</style>

    <?php MostrarSidebar(); ?>
    <?php MostrarHeader(); ?>

    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 p-4 rounded-4 bg-white shadow-sm border">
            <div>
                <h2 class="titulo-seccion mb-1">Consulta de Casas</h2>
                <p class="subtitulo-seccion mb-0">
                    Propiedades disponibles y reservadas con mensualidad entre <strong>₡115,000</strong> y <strong>₡180,000</strong>
                </p>
            </div>
            <a href="/CasoEstudio2/View/Casas/AlquilarCasa.php" class="btn btn-ambar">
                <i class="bi bi-key-fill me-1"></i> Alquilar una Casa
            </a>
        </div>

        <?php if (isset($_GET['exito']) && $_GET['exito'] == 1): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <strong>¡Listo!</strong> El alquiler de la casa se registró correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <div class="card-casas">
            <div class="table-responsive">
                <table class="table tabla-casas align-middle">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Precio Mensual</th>
                            <th>Usuario</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Fecha de Alquiler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($casas)): ?>
                            <?php foreach ($casas as $casa): ?>
                                <?php
                                $esDisponible = empty($casa['UsuarioAlquiler']);
                                $estadoTexto  = $esDisponible ? 'Disponible' : 'Reservada';
                                $badgeClass   = $esDisponible ? 'badge-disponible' : 'badge-reservada';

                                $fechaFormateada = '—';
                                if (!empty($casa['FechaAlquiler'])) {
                                    $fechaFormateada = date('d/m/Y', strtotime($casa['FechaAlquiler']));
                                }
                                ?>
                                <tr>
                                    <td class="fw-medium">
                                        <i class="bi bi-house-door text-warning me-2"></i>
                                        <?= htmlspecialchars($casa['DescripcionCasa']) ?>
                                    </td>
                                    <td class="precio-texto">
                                        ₡<?= number_format((float)$casa['PrecioCasa'], 2, '.', ',') ?>
                                    </td>
                                    <td>
                                        <?php if ($esDisponible): ?>
                                            <span class="text-muted fst-italic">Sin asignar</span>
                                        <?php else: ?>
                                            <span class="fw-medium text-dark">
                                                <i class="bi bi-person-circle text-secondary me-1"></i>
                                                <?= htmlspecialchars($casa['UsuarioAlquiler']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= $badgeClass ?>"><?= $estadoTexto ?></span>
                                    </td>
                                    <td class="text-center text-muted">
                                        <?= $fechaFormateada ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="bi bi-house-exclamation"></i>
                                        <h6 class="fw-bold text-dark mb-1">No hay casas en este rango</h6>
                                        <p class="mb-0 small">No se encontraron propiedades registradas entre ₡115,000 y ₡180,000.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php MostrarFooter(); ?>
    <?php IncludeJS(); ?>
</body>
</html>