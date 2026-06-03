<?php include 'includes/header.php'; ?>
<section class="hero py-5" style="min-height: calc(100vh - 72px);">
    <div class="container h-100 d-flex align-items-center justify-content-center">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-4 text-primary">Bienvenido a DeliveryApp</h1>
            <p class="lead mb-4">La mejor plataforma para pedir comida a domicilio.</p>
            <div>
                <a href="login.php" class="btn btn-primary btn-lg me-2 px-4">Iniciar Sesión</a>
                <a href="registro.php" class="btn btn-outline-secondary btn-lg px-4">Crear Cuenta</a>
            </div>
        </div>
    </div>
</section>

<section class="restaurants py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Restaurantes destacados</h2>
            <p class="text-secondary">Explora restaurantes con entrega rápida y menús especiales.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card restaurant-card h-100">
                    <img src="assets/img/logo_taqueria.svg" class="restaurant-logo mx-auto mt-4" alt="Logo La Taquería del Centro">
                    <div class="card-body text-center">
                        <h5 class="card-title">La Taquería del Centro</h5>
                        <p class="text-muted mb-2">Tacos y comida mexicana</p>
                        <p class="card-text">Sabores auténticos con salsa fresca, tortillas hechas a mano y entrega directa a tu oficina.</p>
                        <a href="#" class="btn btn-primary">Ver menú</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card restaurant-card h-100">
                    <img src="assets/img/logo_italiano.svg" class="restaurant-logo mx-auto mt-4" alt="Logo Sabor Italiano">
                    <div class="card-body text-center">
                        <h5 class="card-title">Sabor Italiano</h5>
                        <p class="text-muted mb-2">Pizza, pasta y más</p>
                        <p class="card-text">Pizzas al horno de leña, pastas caseras y postres tradicionales con entrega rápida.</p>
                        <a href="#" class="btn btn-primary">Ver menú</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card restaurant-card h-100">
                    <img src="assets/img/logo_burger.svg" class="restaurant-logo mx-auto mt-4" alt="Logo Burguer Express">
                    <div class="card-body text-center">
                        <h5 class="card-title">Burguer Express</h5>
                        <p class="text-muted mb-2">Hamburguesas y combos</p>
                        <p class="card-text">Hamburguesas gourmet, papas crujientes y bebidas frías, listas para tu próxima orden.</p>
                        <a href="#" class="btn btn-primary">Ver menú</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>