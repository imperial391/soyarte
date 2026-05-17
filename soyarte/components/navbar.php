<!-- NAVBAR -->
<?php
// =============================================
// navbar.php  —  Soy Arte
// Inclúyelo en cualquier página así:
//   <?php include("navbar.php"); 
// IMPORTANTE: session_start() debe ir ANTES de incluirlo
// Comentarios de ayuda y apoyo por la IA
?>
<nav class="navbar navbar-expand-lg" style="background-color: #b8cfe8;">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            Soy Arte
            <img src="images/Arty.png" alt="Arty" width="40" height="40" style="object-fit:contain;">
        </a>
        <!-- Botón móvil -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navSoyArte"
                aria-controls="navSoyArte"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Links -->
        <div class="collapse navbar-collapse" id="navSoyArte">
            <!-- Izquierda -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="galeria.php">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="artistas.php">Artistas</a></li>
                <li class="nav-item"><a class="nav-link" href="talleres.php">Talleres</a></li>
                <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
            </ul>
            <!-- Derecha: sesión -->
            <div class="ms-auto d-flex align-items-center">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <!-- Usuario logueado -->
                    <div class="dropdown">
                        <a class="btn btn-secondary dropdown-toggle d-flex align-items-center gap-2"
                            href="#" role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fa-solid fa-circle-user"></i>
                            <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <a class="dropdown-item" href="perfil.php">
                                    <i class="fa-solid fa-id-card me-2"></i> Perfil
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="php/logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Sin sesión -->
                    <a class="btn btn-outline-primary me-2" href="login.html">Login</a>
                    <a class="btn btn-primary" href="register.html">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>