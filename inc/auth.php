<?php
if(session_status() !== PHP_SESSION_ACTIVE){ session_start(); }
if(!isset($_SESSION['user'])){
  require dirname(__DIR__) . '/data.php';
  header('Location: ' . $BASE_URL . '/pages/login.php');
  exit;
}