<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: ' . $BASE_URL . '/pages/login.php'); exit; }

$amount = isset($_POST['amount']) ? floatval(str_replace(',', '.', $_POST['amount'])) : 0;
if($amount <= 0){
  header('Location: ' . $BASE_URL . '/pages/rental.php?error=Valor inválido');
  exit;
}

$id = $_SESSION['user']['id'];
add_transaction($id, $amount, 'Depósito');
header('Location: ' . $BASE_URL . '/pages/rental.php?ok=1');
exit;
