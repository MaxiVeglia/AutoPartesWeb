<?php
$base = (strpos(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/paneladmin/') !== false) ? '..' : '.';
?>
<nav class="main-nav">
    <ul>
        <li><a href="<?= $base; ?>/index.php">Inicio / Catálogo</a></li>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <li><a href="<?= $base; ?>/paneladmin/admin.php">Panel de Administración</a></li>
            <li><a href="<?= $base; ?>/paneladmin/crear.php">Agregar Producto</a></li>
        <?php endif; ?>
    </ul>
</nav>