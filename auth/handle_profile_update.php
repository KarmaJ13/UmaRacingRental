<?php
include __DIR__ . '/../data.php';
require __DIR__ . '/../inc/local_users.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: ' . $BASE_URL . '/pages/login.php'); exit; }

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
if($name === '' || $email === ''){
  header('Location: ' . $BASE_URL . '/pages/profile_edit.php?error=Preencha nome e email');
  exit;
}

$users = read_users();
$id = $_SESSION['user']['id'];
foreach($users as &$u){
  if($u['id'] === $id){
    foreach($users as $other){
      if($other['id'] !== $id && strtolower($other['email']) === strtolower($email)){
        header('Location: ' . $BASE_URL . '/pages/profile_edit.php?error=Email já em uso');
        exit;
      }
    }
    $u['name'] = $name;
    $u['email'] = $email;
    if($password !== '' || $password_confirm !== ''){
      if($password !== $password_confirm){
        header('Location: ' . $BASE_URL . '/pages/profile_edit.php?error=As senhas não coincidem');
        exit;
      }
      $u['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
    }
    break;
  }
}
unset($u);
save_users($users);
$_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email];
header('Location: ' . $BASE_URL . '/pages/profile_edit.php?ok=1');
exit;