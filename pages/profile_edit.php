<?php
include __DIR__ . '/../data.php';
include __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/local_users.php';
if(session_status() !== PHP_SESSION_ACTIVE){ session_start(); }
$user = $_SESSION['user'];
$error = isset($_GET['error']) ? $_GET['error'] : '';
$ok = isset($_GET['ok']) ? $_GET['ok'] : '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Editar Perfil</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
  <style>
    .profile-edit{max-width:480px; margin:40px auto; background:rgba(191,219,254,.6); padding:20px; border-radius:12px}
    .profile-edit h1{margin:0 0 12px 0; font-size:1.4rem}
    .profile-edit form{display:flex; flex-direction:column; gap:10px}
    .profile-edit input{padding:10px; border-radius:8px; border:1px solid #93c5fd}
    .profile-edit button{padding:10px; border-radius:8px; border:0; background:rgba(191,219,254,.6); color:#000}
    .error{color:#b91c1c; font-weight:700}
    .ok{color:#065f46; font-weight:700}
  </style>
</head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="layout">
    <?php include __DIR__ . '/../inc/sidebar.php'; ?>
    <main class="main-content">
      <div class="profile-edit">
        <h1>Editar Perfil</h1>
        <?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if($ok): ?><div class="ok">Perfil atualizado</div><?php endif; ?>
        <form action="<?php echo $BASE_URL; ?>/auth/handle_profile_update.php" method="post">
          <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" placeholder="Nome" required />
          <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Email" required />
          <input type="password" name="password" placeholder="Nova senha (opcional)" />
          <input type="password" name="password_confirm" placeholder="Confirmar nova senha (opcional)" />
          <button type="submit">Salvar</button>
        </form>
      </div>
    </main>
    <aside class="right-col"></aside>
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>