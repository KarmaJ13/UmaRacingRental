<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: ' . $BASE_URL . '/pages/login.php'); exit; }

$horse = isset($_POST['horse']) ? trim($_POST['horse']) : '';
$days = isset($_POST['days']) ? intval($_POST['days']) : 1;
if($days < 1) $days = 1;

$selected = null;
foreach($horses as $h){
  if(strcasecmp($h['name'], $horse) === 0){ $selected = $h; break; }
}
if($selected === null){
  header('Location: ' . $BASE_URL . '/pages/rental.php?error=Cavalo inválido');
  exit;
}

$price_per_day = 100.0;
$total = $price_per_day * $days;

$id = $_SESSION['user']['id'];
$user = find_user_by_id($id);
if(!$user){
  header('Location: ' . $BASE_URL . '/pages/login.php');
  exit;
}
$user = ensure_user_wallet_defaults($user);
if(!$user['contract_accepted']){
  header('Location: ' . $BASE_URL . '/pages/rental.php?error=É necessário aceitar o contrato');
  exit;
}
if($user['balance'] < $total){
  header('Location: ' . $BASE_URL . '/pages/rental.php?error=Saldo insuficiente');
  exit;
}

add_transaction($id, -$total, 'Aluguel de ' . $selected['name'] . ' (' . $days . ' dia(s))', ['horse' => $selected['name'], 'days' => $days]);
header('Location: ' . $BASE_URL . '/pages/rental.php?ok=1');
exit;
