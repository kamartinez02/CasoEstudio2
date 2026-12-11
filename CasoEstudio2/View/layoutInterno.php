<?php

function MostrarHeader() {
    echo '
    <div class="container-fluid page-body-wrapper">
    <nav class="navbar p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center"></div>
      <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center text-dark" type="button" data-toggle="minimize">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    ';
}

function MostrarSidebar() {
    echo '
    <div class="container-scroller">
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
          <a class="sidebar-brand brand-logo text-decoration-none px-3 py-2 rounded-3 shadow-sm" href="/CasoEstudio2/View/Casas/consultarCasas.php" style="background-color: rgba(251, 245, 223, 0.95) !important; border: 1px solid rgba(224, 216, 184, 0.8);">
            <span class="fw-bold fs-4 text-dark"><i class="mdi mdi-home-city text-warning"></i> Gestión Casas</span>
          </a>
        </div>
        <ul class="nav">
          
          <li class="nav-item nav-category"><span class="nav-link text-muted fw-bold">Navegación</span></li>

          <li class="nav-item menu-items">
            <a class="nav-link" href="/CasoEstudio2/View/Casas/consultarCasas.php">
              <span class="menu-icon"><i class="mdi mdi-home-search text-dark"></i></span>
              <span class="menu-title text-dark">Consulta de casas</span>
            </a>
          </li>

          <li class="nav-item menu-items">
            <a class="nav-link" href="/CasoEstudio2/View/Casas/alquilarCasa.php">
              <span class="menu-icon"><i class="mdi mdi-key-variant text-dark"></i></span>
              <span class="menu-title text-dark">Alquiler de casas</span>
            </a>
          </li>

        </ul>
      </nav>
    ';
}

function MostrarFooter() {
    echo '
    <footer class="footer">
      <div class="d-flex justify-content-center align-items-center">
        <span class="text-dark fw-bold"><i class="mdi mdi-home-city text-danger"></i> Sistema de Alquiler de Casas</span>
      </div>
    </footer>
    ';
}

function IncludeCSS() {
    echo '
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Sistema de Alquiler de Casas</title>

        <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
        <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
        <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="shortcut icon" href="../assets/images/favicon.png" />

        <style>
            html, body, .container-scroller, .page-body-wrapper, .main-panel {
                min-height: 100vh !important;
                background: url(\'../assets/images/fondis.jpg\') no-repeat center center fixed !important;
                background-size: cover !important;
            }

            .content-wrapper {
                background: transparent !important;
            }

            .navbar,
            .navbar .navbar-menu-wrapper,
            .navbar-brand-wrapper {
                background: transparent !important;
                box-shadow: none !important;
                border-bottom: none !important;
            }

            #sidebar,
            .sidebar,
            .sidebar .sidebar-brand-wrapper,
            .sidebar .nav {
                background: transparent !important;
                border-right: none !important;
                box-shadow: none !important;
            }

            #sidebar .nav .nav-item .nav-link,
            #sidebar .nav .nav-item .nav-link .menu-title {
                font-weight: 700 !important;
                font-size: 1.05rem !important;
            }

            #sidebar .nav .nav-item .nav-link {
                color: #2b2d42 !important;
                background: rgba(255, 255, 255, 0.6) !important;
                border-radius: 8px;
                margin: 4px 10px;
                backdrop-filter: blur(4px);
            }

            #sidebar .nav .nav-item .nav-link:hover {
                background-color: #ffd166 !important;
                color: #2b2d42 !important;
            }

            #sidebar .profile,
            #sidebar .nav-category {
                background: transparent !important;
            }

            .footer {
                background: transparent !important;
                border-top: none !important;
            }

            .card {
                background-color: rgba(255, 255, 255, 0.88) !important;
                border-radius: 12px !important;
                border: 1px solid rgba(224, 216, 184, 0.7) !important;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06) !important;
                color: #2b2d42 !important;
            }

            .table,
            .table tbody,
            .table tbody tr,
            .table tbody td,
            .table tbody th {
                background-color: #ffffff !important;
                color: #2b2d42 !important;
            }

            .table-hover tbody tr:hover,
            .table-hover tbody tr:hover > td,
            .table-hover tbody tr:hover > th {
                background-color: #ffffff !important;
                color: #2b2d42 !important;
                box-shadow: none !important;
            }
        </style>
    </head>
    ';
}

function IncludeJS() {
    echo '
    <script src="../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../assets/js/off-canvas.js"></script>
    <script src="../assets/js/misc.js"></script>
    ';
}
?>