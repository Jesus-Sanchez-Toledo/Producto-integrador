<?php
function load_users() {
    $f = __DIR__ . '/users.json';
    if (!file_exists($f)) file_put_contents($f, json_encode([]));
    $json = file_get_contents($f);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}
function save_users($users) {
    $f = __DIR__ . '/users.json';
    file_put_contents($f, json_encode($users, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}
function find_user_index($email) {
    $users = load_users();
    foreach ($users as $i=>$u) if (strtolower($u['email'])===strtolower($email)) return $i;
    return false;
}
function ensure_user_dir($email) {
    $safe = 'user_' . sha1(strtolower(trim($email)));
    $dir = __DIR__ . '/uploads/' . $safe . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    return $dir;
}
function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>