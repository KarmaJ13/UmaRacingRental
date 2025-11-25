<?php
include __DIR__ . '/../data.php';
session_start();
if(isset($_SESSION['user'])){ header('Location: ' . $BASE_URL . '/index.php'); exit; }
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Entrar</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
  <style>
    .login-box{max-width:380px; margin:40px auto; background:rgba(191,219,254,.6); padding:14px; border-radius:12px}
    .login-box h1{margin:0 0 12px 0; font-size:1.8rem; text-align:center}
    .login-box form{display:flex; flex-direction:column; gap:10px}
    .login-box input{padding:10px; border-radius:8px; border:1px solid #93c5fd}
    .login-box button{padding:10px; border-radius:8px; border:0; background:#1e40af; color:#fff; font-size:1.2rem}
    .error{color:#b91c1c; font-weight:700}
  </style>
</head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="auth-wrap">
    <main class="main-content">
      <div class="login-box">
        <h1>Entrar</h1>
        <?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form action="<?php echo $BASE_URL; ?>/auth/handle_login.php" method="post">
          <input type="email" name="email" placeholder="Email" required />
          <input type="password" name="password" placeholder="Senha" required />
          <button type="submit">Entrar</button>
        </form>
        <p><a href="<?php echo $BASE_URL; ?>/pages/register.php">Criar uma conta</a></p>
      </div>
    </main>
    
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>