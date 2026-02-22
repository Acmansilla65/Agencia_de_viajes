<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>

<nav>
    <div class="menu1">
        <ul class="menu">
            <li><a href="Index.php" class="logo"><img src="Assets/img/logo.jpg" alt="logo" id="logoimg"></a></li>
            <li><a href="#">Destinos</a>
                <ul class="submenu">
                    <li><a href="Africa.php">África</a></li>
                    <li><a href="Europa.php">Europa</a></li>
                    <li><a href="Asia.php">Asia</a></li>
                    <li><a href="America.php">América</a></li>
                    <li><a href="Oceania.php">Oceanía</a></li>
                </ul>
            </li>
            <li><a href="Reserva.php">Reservas</a></li>
            <li><a href="Qsomos.php">¿Quiénes Somos?</a></li>
            <li><a href="Ayuda.php">Ayuda</a></li>

            <?php if (isset($_SESSION['usuario_nombre'])): ?>
                <li><a href="Vuelos.php">Tus vuelos, <label><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></label></a></li>
                <li><a href="CierreSesion.php" class="btn-logout">➜] Cerrar Sesión</a></li>
            <?php else: ?>
                <li><a href="Perfil.php">Registrarte</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>