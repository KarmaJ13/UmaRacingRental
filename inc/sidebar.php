<?php
// inc/sidebar.php
?>
<aside class="sidebar">
  <nav>
    <ul>
      <?php
        $current = isset($_SERVER['PHP_SELF']) ? $_SERVER['PHP_SELF'] : '';
        $mode = isset($_GET['mode']) ? $_GET['mode'] : null;
        $is_home = strpos($current, $BASE_URL . '/index.php') !== false;
        $is_list = strpos($current, $BASE_URL . '/pages/list.php') !== false;
        $is_trainer_profile = strpos($current, $BASE_URL . '/pages/trainer.php') !== false;
        $is_rental = strpos($current, $BASE_URL . '/pages/rental.php') !== false;
        $home_cls = $is_home ? 'active' : '';
        $horses_cls = ($is_list && $mode !== 'trainers') ? 'active' : '';
        $trainers_cls = (($is_list && $mode === 'trainers') || $is_trainer_profile) ? 'active' : '';
        $rental_cls = $is_rental ? 'active' : '';
      ?>
      <li><a href="<?php echo $BASE_URL; ?>/index.php" class="<?php echo $home_cls; ?>">Início</a></li>
      <li><a href="<?php echo $BASE_URL; ?>/pages/list.php" class="<?php echo $horses_cls; ?>">Cavalos</a></li>
      <li><a href="<?php echo $BASE_URL; ?>/pages/list.php?mode=trainers" class="<?php echo $trainers_cls; ?>">Treinadores</a></li>
      <li><a href="<?php echo $BASE_URL; ?>/pages/rental.php" class="<?php echo $rental_cls; ?>">Aluguel</a></li>
    </ul>
  </nav>

  
</aside>
