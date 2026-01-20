<?php
session_start();

$host = 'localhost';
$db   = 'transporte_escolar';
$charset = 'utf8mb4';

$username = $_POST['username'];
$password = $_POST['password'];

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // Intentar conexión REAL a MySQL
    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Determinar rol según usuario MySQL
    switch ($username) {
        case 'trans_admin':
            $role = 'admin';
            break;
        case 'trans_app':
            $role = 'app';
            break;
        case 'trans_read':
            $role = 'read';
            break;
        default:
            // Usuario MySQL válido pero no autorizado para la app
            die('Usuario sin permisos para el sistema');
    }

    $_SESSION['logged'] = true;
    $_SESSION['role'] = $role;
    $_SESSION['db_user'] = $username;

    header('Location: ../public/dashboard.php');
    exit;

} catch (PDOException $e) {
    echo "Usuario o contraseña incorrectos";
}
