
<?php
function local_users_path(){
  return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'users.json';
}

function read_users(){
  $path = local_users_path();
  if(!file_exists($path)) return [];
  $json = file_get_contents($path);
  $data = json_decode($json, true);
  return is_array($data) ? $data : [];
}

function save_users($users){
  $path = local_users_path();
  if(!is_dir(dirname($path))){
    mkdir(dirname($path), 0777, true);
  }
  $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  file_put_contents($path, $json, LOCK_EX);
}

function find_user_by_email($email){
  $emailNorm = strtolower(trim($email));
  foreach(read_users() as $u){
    if(isset($u['email']) && strtolower($u['email']) === $emailNorm){
      return $u;
    }
  }
  return null;
}

function find_user_by_id($id){
  foreach(read_users() as $u){
    if(isset($u['id']) && $u['id'] === $id){
      return $u;
    }
  }
  return null;
}

function ensure_user_wallet_defaults($u){
  if(!isset($u['balance'])) $u['balance'] = 0;
  if(!isset($u['transactions']) || !is_array($u['transactions'])) $u['transactions'] = [];
  if(!isset($u['contract_accepted'])) $u['contract_accepted'] = false;
  return $u;
}

function update_user_by_id($id, $mutator){
  $users = read_users();
  $updated = false;
  foreach($users as &$u){
    if(isset($u['id']) && $u['id'] === $id){
      $u = ensure_user_wallet_defaults($u);
      $new = call_user_func($mutator, $u);
      if(is_array($new)) $u = $new;
      $updated = true;
      break;
    }
  }
  unset($u);
  if($updated) save_users($users);
  return $updated;
}

function add_transaction($id, $amount, $description, $meta = []){
  $amountNum = floatval($amount);
  return update_user_by_id($id, function($u) use ($amountNum, $description, $meta){
    $tx = [
      'id' => uniqid('', true),
      'type' => $amountNum >= 0 ? 'credit' : 'debit',
      'amount' => $amountNum,
      'description' => $description,
      'meta' => $meta,
      'date' => date('c'),
    ];
    $u['transactions'][] = $tx;
    $u['balance'] = isset($u['balance']) ? ($u['balance'] + $amountNum) : $amountNum;
    return $u;
  });
}

function accept_contract($id){
  return update_user_by_id($id, function($u){
    $u['contract_accepted'] = true;
    return $u;
  });
}
