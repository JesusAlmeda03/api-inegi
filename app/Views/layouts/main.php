<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel de navegación de la aplicación">
    <title><?= esc($title) ?> | INEGI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 264px;
            --ink: #343a40;
            --muted: #6c757d;
            --surface: #ffffff;
            --canvas: #f4f4f5;
            --brand: #b4232f;
            --bs-primary: #b4232f;
            --bs-primary-rgb: 180, 35, 47;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
        }

        .app-sidebar {
            --bs-offcanvas-width: var(--sidebar-width);
            width: var(--sidebar-width);
            background: var(--surface);
            border-right: 1px solid #e1e2e4;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 12px;
            background: #fbeaec;
            color: var(--brand);
            font-size: 1.35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: .75rem .9rem;
            border-radius: .65rem;
            color: #5c636a;
            font-weight: 500;
            text-decoration: none;
        }

        .sidebar-link:hover {
            background: #f1f1f2;
            color: var(--brand);
        }

        .sidebar-link.active {
            background: #fbeaec;
            color: var(--brand);
            font-weight: 600;
        }

        .sidebar-link i {
            font-size: 1.1rem;
        }

        .app-main {
            min-width: 0;
        }

        .topbar {
            min-height: 72px;
            background: var(--surface);
            border-bottom: 1px solid #e1e2e4;
        }

        .page-content {
            max-width: 1280px;
        }

        .text-muted-custom {
            color: var(--muted);
        }

        .welcome-card {
            overflow: hidden;
            border: 0;
            background: linear-gradient(115deg, #92202a, #c93c48);
            color: #fff;
        }

        .welcome-card .welcome-icon {
            display: grid;
            width: 104px;
            height: 104px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            font-size: 2.5rem;
        }

        .section-card {
            border: 1px solid #e1e2e4;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1.25rem rgba(23, 43, 77, .08);
        }

        .section-icon {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: 12px;
            background: #fbeaec;
            color: var(--brand);
            font-size: 1.2rem;
        }

        @media (min-width: 992px) {
            .app-sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
            }
        }
    </style>
</head>
<body>
<div class="d-flex min-vh-100">
    <aside class="offcanvas-lg offcanvas-start app-sidebar d-flex flex-column p-3" tabindex="-1" id="appSidebar" aria-labelledby="sidebarTitle">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="<?= site_url('/') ?>">
                <span class="brand-mark"><i class="bi bi-bar-chart-line-fill" aria-hidden="true"></i></span>
                <span>
                    <span class="d-block fw-bold">INEGI</span>
                    <span class="small text-muted-custom">Panel de gestión</span>
                </span>
            </a>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" aria-label="Cerrar menú"></button>
        </div>

        <h2 id="sidebarTitle" class="visually-hidden">Navegación principal</h2>
        <nav class="nav flex-column gap-1" aria-label="Navegación principal">
            <a class="sidebar-link <?= $activeSection === 'inicio' ? 'active' : '' ?>" href="<?= site_url('/') ?>" <?= $activeSection === 'inicio' ? 'aria-current="page"' : '' ?> data-bs-dismiss="offcanvas">
                <i class="bi bi-house-door" aria-hidden="true"></i>
                <span>Inicio</span>
            </a>
            <a class="sidebar-link <?= $activeSection === 'tareas' ? 'active' : '' ?>" href="<?= site_url('tareas') ?>" <?= $activeSection === 'tareas' ? 'aria-current="page"' : '' ?> data-bs-dismiss="offcanvas">
                <i class="bi bi-check2-square" aria-hidden="true"></i>
                <span>Tareas</span>
            </a>
        </nav>

        <div class="mt-auto border-top pt-3 px-2 small text-muted-custom">
            Aplicación INEGI
        </div>
    </aside>

    <div class="app-main flex-grow-1">
        <header class="topbar d-flex align-items-center gap-3 px-3 px-lg-4">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Abrir menú de navegación">
                <i class="bi bi-list fs-5" aria-hidden="true"></i>
            </button>
            <div class="flex-grow-1">
                <span class="small text-muted-custom">Panel de gestión</span>
                <h1 class="h5 mb-0"><?= esc($title) ?></h1>
            </div>
            <span class="d-none d-sm-inline-flex align-items-center gap-2 small text-muted-custom">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                INEGI
            </span>
        </header>

        <main class="page-content container-fluid p-3 p-md-4 p-xl-5">
            <?= $content ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
