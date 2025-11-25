<?php
include __DIR__ . '/../data.php';
include __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/local_users.php';

$id = $_SESSION['user']['id'];
$user = find_user_by_id($id);
$user = ensure_user_wallet_defaults($user);
$error = isset($_GET['error']) ? $_GET['error'] : '';
$ok = isset($_GET['ok']) ? $_GET['ok'] : '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Aluguel e Saldo</title>
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/css/style.css">
  <style>
    .wallet{display:grid; grid-template-columns:1fr 1fr; gap:18px}
    .box{background:rgba(191,219,254,.6); padding:14px; border-radius:12px}
    .box h3{margin:0 0 8px}
    .ok{color:#065f46; font-weight:700}
    .error{color:#b91c1c; font-weight:700}
    table{width:100%; border-collapse:collapse}
    th,td{padding:8px; border-bottom:1px solid #93c5fd; text-align:left}
    .amount{font-weight:700}
  </style>
  </head>
<body>
  <?php include __DIR__ . '/../inc/header.php'; ?>
  <div class="layout">
    <?php include __DIR__ . '/../inc/sidebar.php'; ?>

    <main class="main-content">
      <section class="wallet">
        <div class="box">
          <h3>Saldo</h3>
          <p class="amount">R$ <?php echo number_format($user['balance'], 2, ',', '.'); ?></p>
          <?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
          <?php if($ok): ?><div class="ok">Operação realizada</div><?php endif; ?>
          <form action="<?php echo $BASE_URL; ?>/auth/handle_wallet_topup.php" method="post" style="display:flex; gap:8px; margin-top:8px">
            <input type="number" name="amount" step="0.01" min="1" placeholder="Valor" style="padding:8px; border-radius:8px; border:1px solid #93c5fd" />
            <button style="padding:8px 10px; border-radius:8px; border:0; background:#1e40af; color:#fff">Depositar</button>
          </form>
        </div>

        <div class="box">
          <h3>Contrato</h3>
          <?php if($user['contract_accepted']): ?>
            <p>Contrato aceito.</p>
          <?php else: ?>
            <p>Ao alugar um cavalo, você concorda com as regras de uso, responsabilidade por danos, e pagamento antecipado. O aluguel é por dia e exige saldo suficiente.</p>
            <form action="<?php echo $BASE_URL; ?>/auth/handle_contract_accept.php" method="post" style="margin-top:8px">
              <button style="padding:8px 10px; border-radius:8px; border:0; background:#1e40af; color:#fff">Aceitar contrato</button>
            </form>
          <?php endif; ?>
        </div>
      </section>

      <section style="margin-top:18px" class="box">
        <h3>Alugar cavalo</h3>
        <form action="<?php echo $BASE_URL; ?>/auth/handle_rent.php" method="post" style="display:flex; gap:8px; align-items:flex-end">
          <div>
            <label> Cavalo </label>
            <select name="horse" style="padding:8px; border-radius:8px; border:1px solid #93c5fd">
              <?php foreach($horses as $h): ?>
                <option value="<?php echo htmlspecialchars($h['name']); ?>"><?php echo htmlspecialchars($h['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label> Dias </label>
            <input type="number" name="days" value="1" min="1" style="padding:8px; border-radius:8px; border:1px solid #93c5fd" />
          </div>
          <button style="padding:8px 10px; border-radius:8px; border:0; background:#1e40af; color:#fff">Alugar</button>
        </form>
        <p style="margin-top:6px">Preço: R$ 100,00 por dia.</p>
      </section>

      <section style="margin-top:18px" class="box">
        <h3>Extrato</h3>
        <?php
          $txs = is_array($user['transactions']) ? array_reverse($user['transactions']) : [];
          $txs = array_slice($txs, 0, 20);
        ?>
        <?php if(empty($txs)): ?>
          <p>Sem movimentações.</p>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Valor</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($txs as $t): ?>
                <tr>
                  <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($t['date']))); ?></td>
                  <td><?php echo htmlspecialchars($t['description']); ?></td>
                  <td><?php echo htmlspecialchars($t['type']); ?></td>
                  <td><?php echo ($t['amount'] >= 0 ? '+' : '-') . ' R$ ' . number_format(abs($t['amount']), 2, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </section>
    </main>

    <aside class="right-col"></aside>
  </div>
  <?php include __DIR__ . '/../inc/footer.php'; ?>
  <script src="<?php echo $BASE_URL; ?>/assets/js/app.js"></script>
</body>
</html>
