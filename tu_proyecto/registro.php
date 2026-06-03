<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-center mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">Crear Cuenta</h3>
                        <form action="procesar_registro.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" name="nombre" required>
                                <div class="invalid-feedback">Por favor ingresa tu nombre.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" name="correo" required>
                                <div class="invalid-feedback">Ingresa un correo válido.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" class="form-control" name="password" required>
                                <div class="invalid-feedback">La contraseña es obligatoria.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de Usuario</label>
                                <select class="form-select" name="rol_id" required>
                                    <option value="">Selecciona un rol...</option>
                                    <option value="1">Cliente</option>
                                    <option value="2">Restaurante</option>
                                </select>
                                <div class="invalid-feedback">Selecciona tu tipo de cuenta.</div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Registrarse</button>
                            <div class="text-center mt-3">
                                <a href="login.php" class="text-decoration-none">¿Ya tienes cuenta? Inicia sesión</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>