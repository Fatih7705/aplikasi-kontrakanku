<?php
require __DIR__.'/db.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp '.number_format((int)$n,0,',','.');}
function need($role){ if(empty($_SESSION['u'])||$_SESSION['u']['role']!==$role){header('Location: login.php');exit;} }
function flash($m=null){ if($m!==null){$_SESSION['f']=$m;return;} $f=$_SESSION['f']??''; unset($_SESSION['f']); return $f; }
function foto($f){ return $f&&is_file(__DIR__."/../uploads/$f") ? "uploads/".e($f) : null; }
function top($title){
  $u=$_SESSION['u']; $cur=basename($_SERVER['PHP_SELF']);
  $menu=$u['role']==='admin'
   ? ['dashboard.php'=>['🏡','Beranda'],'units.php'=>['🏘️','Unit kontrakan'],'tenants.php'=>['👥','Penyewa']]
   : ['my_unit.php'=>['🏡','Rumah saya']];
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>'.e($title).' · Kontrakanku</title><link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css"></head><body><div class="app"><aside class="side">
  <div class="brand"><span>🏠</span> Kontrakanku</div><nav>';
  foreach($menu as $f=>[$i,$t]) echo '<a href="'.$f.'" class="'.($cur===$f?'on':'').'"><span>'.$i.'</span>'.$t.'</a>';
  echo '</nav><div class="me"><b>'.e($u['nama']).'</b><small>'.($u['role']==='admin'?'Admin':'Penyewa').'</small><a href="logout.php" class="btn ghost sm">Keluar</a></div></aside><main class="main">';
  if($m=flash()) echo '<div class="toast">'.e($m).'</div>';
}
function bottom(){ echo '</main></div></body></html>'; }
