<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
if($name === '' || $email === '' || $password === '' || $password_confirm === ''){
  header('Location: ' . $BASE_URL . '/pages/register.php?error=Preencha todos os campos');
  exit;
}

if($password !== $password_confirm){
  header('Location: ' . $BASE_URL . '/pages/register.php?error=As senhas não coincidem');
  exit;
}

if(find_user_by_email($email)){
  header('Location: ' . $BASE_URL . '/pages/register.php?error=Email já cadastrado');
  exit;
}

$users = read_users();
$maxId = 0;
foreach($users as $u){ if(isset($u['id']) && $u['id'] > $maxId) $maxId = $u['id']; }
$hash = password_hash($password, PASSWORD_BCRYPT);
$new = [
  'id' => $maxId + 1,
  'name' => $name,
  'email' => $email,
  'password_hash' => $hash,
  'created_at' => date('c'),
  'balance' => 0,
  'transactions' => [],
  'contract_accepted' => false,
];
$users[] = $new;
save_users($users);

$_SESSION['user'] = ['id' => $new['id'], 'name' => $name, 'email' => $email];
header('Location: ' . $BASE_URL . '/index.php');
exit;
