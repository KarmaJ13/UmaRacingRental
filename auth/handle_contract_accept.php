<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: ' . $BASE_URL . '/pages/login.php'); exit; }

$id = $_SESSION['user']['id'];
accept_contract($id);
header('Location: ' . $BASE_URL . '/pages/rental.php?ok=1');
exit;
