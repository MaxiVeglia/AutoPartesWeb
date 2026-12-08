<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = (strpos(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/paneladmin/') !== false) ? '..' : '.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Max AutoPartes</title>
    <link rel="stylesheet" href="<?= $base; ?>/styles/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="marca-header">
                <h1>
                    <a href="<?= $base; ?>/index.php" class="titulo-link">Max AutoPartes</a>
                </h1>
                <p>Sistema de Gestión de Repuestos y Accesorios</p>
            </div>

            <div class="acciones-header">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <span class="usuario-saludo">
                        Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
                    </span>
                    <a href="<?= $base; ?>/logout.php" class="login-button">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                <?php else: ?>
                    <a href="<?= $base; ?>/login.php" class="login-button">
                        <i class="fas fa-user"></i> Iniciar Sesión
                    </a>
                    <a href="<?= $base; ?>/registro.php" class="login-button">
                        <i class="fas fa-user-plus"></i> Registrarse
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>