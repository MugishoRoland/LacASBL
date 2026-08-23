<?php
require_once __DIR__ . '/config/config.php';

$_SESSION = [];
session_destroy();

session_start();
$_SESSION['flash'][] = ['type' => 'success', 'message' => 'Vous avez été déconnecté avec succès.'];
header('Location: ' . BASE_URL . 'login.php');
exit;
