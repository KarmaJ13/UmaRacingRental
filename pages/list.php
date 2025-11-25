<?php
include __DIR__ . '/../data.php';
include __DIR__ . '/../inc/auth.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'horses';
$q = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : '';
if(!isset($horses) || !is_array($horses)) $horses = [];

if($mode === 'trainers'){
  $byTrainer = [];
  foreach($horses as $h){
    $t = isset($h['trainer']) ? $h['trainer'] : 'Desconhecido';
    if(!isset($byTrainer[$t])){
      $byTrainer[$t] = ['name' => $t, 'img' => $h['img'], 'horses' => [$h['name']]];
    } else {
      $byTrainer[$t]['horses'][] = $h['name'];
      if(empty($byTrainer[$t]['img'])) $byTrainer[$t]['img'] = $h['img'];
    }
  }
  $items = [];
  foreach($byTrainer as $t){
    $t['desc'] = 'Cavalos: ' . implode(', ', $t['horses']);
    $items[] = $t;
  }
} else {
  $items = $horses;
}

$results = [];
if($q === ''){
  $results = $items;
} else {
  foreach($items as $h){
    $name = isset($h['name']) ? $h['name'] : '';
    if(stripos($name, $q) !== false){
      $results[] = $h;
    }
  }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo ($mode === 'trainers') ? 'Lista — Treinadores' : 'Lista — Cavalos'; ?></title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="layout">
    <?php include __DIR__ . '/../inc/sidebar.php'; ?>

    <main class="main-content">
      <h2><?php echo ($mode === 'trainers') ? 'Treinadores' : 'Cavalos'; ?></h2>
      <form action="<?php echo $BASE_URL; ?>/pages/list.php" method="get" style="display:flex; gap:6px; margin:10px 0 16px">
        <input type="hidden" name="mode" value="<?php echo htmlspecialchars($mode); ?>" />
        <input name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ; ?>" placeholder="<?php echo ($mode === 'trainers') ? 'Pesquisar treinadores...' : 'Pesquisar cavalos...'; ?>" style="padding:8px 10px; border-radius:6px; border:1px solid #93c5fd" />
        <button style="padding:8px 10px; border-radius:6px; background:rgba(191,219,254,.6); border:0; color:#000">Buscar</button>
      </form>
      <div class="list">
        <?php if(empty($results)): ?>
          <p>Nenhum resultado encontrado.</p>
        <?php else: ?>
          <?php foreach($results as $h): ?>
            <div class="list-item">
              <img src="<?php echo $BASE_URL; ?>/img/<?php echo htmlspecialchars($h['img']); ?>" alt="" onerror="this.onerror=null;this.src='<?php echo $BASE_URL; ?>/img/Special_Week.jpg';">
              <div>
                <?php if($mode === 'trainers'): ?>
                  <a class="title" href="<?php echo $BASE_URL; ?>/pages/trainer.php?name=<?php echo urlencode($h['name']); ?>">
                    <?php echo htmlspecialchars($h['name']); ?>
                  </a>
                <?php else: ?>
                  <a class="title" href="<?php echo $BASE_URL; ?>/pages/profile.php?name=<?php echo urlencode($h['name']); ?>">
                    <?php echo htmlspecialchars($h['name']); ?>
                  </a>
                <?php endif; ?>
                <p class="muted"><?php echo htmlspecialchars($h['desc']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>

    <aside class="right-col"></aside>
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
  <script src="<?php echo $BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
