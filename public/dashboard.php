<?php
require_once '../core/auth_guard.php';

$role = $_SESSION['role'];
?>

<h1>Dashboard</h1>

<p>Rol actual: <strong><?= strtoupper($role) ?></strong></p>

<ul>
<?php if ($role != 'read'): ?>
    <li><a href="#">Responsables</a></li>
    <li><a href="#">Alumnos</a></li>
    <li><a href="#">Rutas</a></li>
<?php endif; ?>

<li><a href="#">Inscripciones</a></li>

<?php if ($role == 'admin'): ?>
    <li><a href="#">Configuración</a></li>
<?php endif; ?>
</ul>

<a href="../auth/logout.php">Cerrar sesión</a>
