<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
if($email === '' || $password === ''){
  header('Location: ' . $BASE_URL . '/pages/login.php?error=Credenciais inválidas');
  exit;
}

$user = find_user_by_email($email);
if(!$user || !password_verify($password, $user['password_hash'])){
  header('Location: ' . $BASE_URL . '/pages/login.php?error=Email ou senha incorretos');
  exit;
}

$_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
header('Location: ' . $BASE_URL . '/index.php');
exit;