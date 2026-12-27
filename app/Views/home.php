<section class="mb-4 mb-lg-5">
    <div class="card welcome-card rounded-4 shadow-sm">
        <div class="card-body p-4 p-lg-5 d-flex align-items-center justify-content-between gap-4">
            <div>
                <p class="text-uppercase small fw-semibold mb-2 opacity-75">Tu espacio de trabajo</p>
                <h2 class="display-6 fw-semibold mb-3">Bienvenido</h2>
                <p class="mb-0 opacity-75">Accede rápidamente a las secciones de la aplicación desde el menú lateral.</p>
            </div>
            <div class="welcome-icon d-none d-sm-grid" aria-hidden="true">
                <i class="bi bi-compass"></i>
            </div>
        </div>
    </div>
</section>

<section aria-labelledby="sectionsTitle">
    <div class="mb-3">
        <h2 id="sectionsTitle" class="h4 mb-1">Secciones</h2>
        <p class="text-muted-custom mb-0">Elige a dónde quieres ir.</p>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-4">
            <a href="<?= site_url('tareas') ?>" class="card section-card rounded-4 h-100 text-decoration-none text-dark">
                <div class="card-body p-4">
                    <span class="section-icon mb-3"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
                    <h3 class="h5">Tareas</h3>
                    <p class="text-muted-custom mb-3">Consulta la sección de tareas de la aplicación.</p>
                    <span class="small fw-semibold text-primary">Ir a tareas <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></span>
                </div>
            </a>
        </div>
    </div>
</section>
