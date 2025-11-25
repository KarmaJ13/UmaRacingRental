<?php
include __DIR__ . '/../data.php';
include __DIR__ . '/../inc/auth.php';

$name = isset($_GET['name']) ? trim($_GET['name']) : '';
$h = null;
foreach($horses as $item){
  if(strcasecmp($item['name'], $name) === 0){
    $h = $item;
    break;
  }
}
if($h === null){
  header('Location: ' . $BASE_URL . '/pages/list.php');
  exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo htmlspecialchars($h['name']); ?> — Perfil</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="layout">
    <?php include __DIR__ . '/../inc/sidebar.php'; ?>

    <main class="main-content profile">
      <div class="profile-card">
        <div class="left">
          <img src="<?php echo $BASE_URL; ?>/img/<?php echo htmlspecialchars($h['img']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>" onerror="this.onerror=null;this.src='<?php echo $BASE_URL; ?>/img/Special_Week.jpg';">
        </div>
        <div class="right">
          <h1><?php echo htmlspecialchars($h['name']); ?></h1>
          <p class="muted"><?php echo htmlspecialchars($h['breed']); ?> · <?php echo htmlspecialchars($h['age']); ?> · <?php echo htmlspecialchars($h['gender']); ?></p>
          <p><?php echo htmlspecialchars($h['desc']); ?></p>

          
        </div>
      </div>
    </main>

    
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
  <script src="<?php echo $BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
