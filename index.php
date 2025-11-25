<?php
include __DIR__ . "/data.php";
include __DIR__ . "/inc/auth.php";
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Home — Galeria de Cavalos</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
</head>
<body>
  <?php include "inc/header.php"; ?>

  <div class="layout">
    <?php include "inc/sidebar.php"; ?>

    <main class="main-content">
      <section class="hero">
        <h1>Melhores Cavalos</h1>
      </section>

      <section class="cards-grid">
        <?php
          $top_names = ['Symboli Rudolf','Deep Impact','Tokai Teio','Special Week','Kitasan Black'];
          $topFive = [];
          foreach($horses as $h){
            if(in_array($h['name'], $top_names)) $topFive[] = $h;
          }
        ?>
        <?php foreach($topFive as $h): ?>
          <article class="card">
            <a href="<?php echo $BASE_URL; ?>/pages/profile.php?name=<?php echo urlencode($h['name']); ?>">
              <div class="thumb">
                <img src="<?php echo $BASE_URL; ?>/img/<?php echo htmlspecialchars($h['img']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>" onerror="this.onerror=null;this.src='<?php echo $BASE_URL; ?>/img/Special_Week.jpg';">
              </div>
              <div class="card-body">
                <h3><?php echo htmlspecialchars($h['name']); ?></h3>
                <p class="muted"><?php echo htmlspecialchars($h['breed']); ?> · <?php echo htmlspecialchars($h['age']); ?> · Treinador: <?php echo htmlspecialchars($h['trainer']); ?></p>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </section>
    </main>

    <aside class="right-col">
      <div class="box">
        <h4>Treinadores</h4>
        <ul>
          <?php
            $top_names = ['Symboli Rudolf','Deep Impact','Tokai Teio','Special Week','Kitasan Black'];
            $trainerSet = [];
            foreach($horses as $h){
              if(in_array($h['name'], $top_names) && isset($h['trainer'])){
                $trainerSet[$h['trainer']] = true;
              }
            }
            $trainerNames = array_keys($trainerSet);
            sort($trainerNames);
          ?>
          <?php foreach($trainerNames as $name): ?>
            <li><a href="<?php echo $BASE_URL; ?>/pages/trainer.php?name=<?php echo urlencode($name); ?>"><?php echo htmlspecialchars($name); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>

  <?php include "inc/footer.php"; ?>
  <script src="<?php echo $BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
