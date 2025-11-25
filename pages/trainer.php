<?php
include __DIR__ . '/../data.php';
include __DIR__ . '/../inc/auth.php';

$name = isset($_GET['name']) ? trim($_GET['name']) : '';
$trainerName = $name;
$trainerImg = '';
$trainerDesc = '';
$trainerAge = '—';
$trainerHorses = [];

foreach($horses as $h){
  if(isset($h['trainer']) && strcasecmp($h['trainer'], $trainerName) === 0){
    if($trainerImg === '') $trainerImg = $h['img'];
    $trainerHorses[] = $h['name'];
  }
}

if(isset($trainers_meta) && isset($trainers_meta[$trainerName])){
  $meta = $trainers_meta[$trainerName];
  if(isset($meta['age'])) $trainerAge = $meta['age'];
  if(isset($meta['desc'])) $trainerDesc = $meta['desc'];
}

if(empty($trainerHorses)){
  header('Location: ' . $BASE_URL . '/pages/list.php?mode=trainers');
  exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo htmlspecialchars($trainerName); ?> — Treinador</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
  <style>
    .trainer-profile{display:flex; gap:18px; background:#dbeafe; padding:18px; border-radius:10px}
    .trainer-profile .left img{width:320px; max-width:100%; border-radius:8px}
  </style>
  </head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="layout">
    <?php include __DIR__ . '/../inc/sidebar.php'; ?>

    <main class="main-content profile">
      <div class="trainer-profile">
        <div class="left">
          <img src="<?php echo $BASE_URL; ?>/img/<?php echo htmlspecialchars($trainerImg); ?>" alt="<?php echo htmlspecialchars($trainerName); ?>" onerror="this.onerror=null;this.src='<?php echo $BASE_URL; ?>/img/Special_Week.jpg';">
        </div>
        <div class="right">
          <h1><?php echo htmlspecialchars($trainerName); ?></h1>
          <p class="muted">Idade: <?php echo htmlspecialchars($trainerAge); ?></p>
          <p><?php echo htmlspecialchars($trainerDesc); ?></p>
          <div class="meta">
            <p><strong>Cavalos:</strong> <?php echo htmlspecialchars(implode(', ', $trainerHorses)); ?></p>
          </div>
        </div>
      </div>
    </main>

    
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
  <script src="<?php echo $BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>