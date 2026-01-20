<?php
session_start();

if (!isset($_SESSION['logged'])) {
    header('Location: ../auth/login.php');
    exit;
}
