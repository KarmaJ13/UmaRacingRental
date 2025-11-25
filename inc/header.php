<?php
if(session_status() !== PHP_SESSION_ACTIVE){ session_start(); }
?>
<header class="site-header">
  <div class="logo">
    <a href="<?php echo $BASE_URL; ?>/index.php">UMA Japanese Racing</a>
  </div>

  <div class="header-actions">
    <?php if(isset($_SESSION['user'])): ?>
      <a class="profile-fab" href="<?php echo $BASE_URL; ?>/pages/profile_edit.php">Editar perfil</a>
      <a class="logout-fab" href="<?php echo $BASE_URL; ?>/auth/logout.php">Sair (<?php echo htmlspecialchars($_SESSION['user']['name']); ?>)</a>
    <?php else: ?>
    <?php endif; ?>
  </div>
</header>
