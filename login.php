<?php require 'inc/core.php';
if(user())go('index.php');$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check();
 if(($_SESSION['try']??0)>=5&&time()<($_SESSION['lock']??0))$err='Terlalu banyak percobaan. Coba lagi sebentar lagi.';
 else{$u=q('SELECT u.*,r.nama_role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.username=?',[trim($_POST['u']??'')])->fetch();
  if($u&&password_verify($_POST['p']??'',$u['password'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'nama'=>$u['nama'],'username'=>$u['username'],'role_id'=>$u['role_id'],'role'=>$u['nama_role']];$_SESSION['try']=0;logact('Login');go('index.php');}
  $_SESSION['try']=($_SESSION['try']??0)+1;if($_SESSION['try']>=5)$_SESSION['lock']=time()+30;$err='Username atau password salah.';}}
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk - Persediaan Barang</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div class="lg"><div class="l"><div class="brand"><div class="logo">P</div><div>Persediaan Barang<small>Sistem Informasi Inventori</small></div></div>
<div><h1>Pantau stok, catat mutasi, kendalikan akses.</h1><p>Kelola barang, kategori, supplier, dan transaksi stok dengan hak akses sesuai peran masing-masing pengguna.</p></div><small style="color:#7d8bb2">UAS 07TPLE004 &middot; Riyan Hidayat &middot; 231011400539</small></div>
<div class="r"><form method="post"><h2>Masuk</h2><p class="sub">Gunakan akun yang diberikan administrator.</p><input type="hidden" name="t" value="<?=csrf()?>">
<label>Username<input name="u" autofocus required autocomplete="username"></label><label>Password<input name="p" type="password" required autocomplete="current-password"></label>
<div class="err"><?=e($err)?></div><button class="btn p" style="width:100%;padding:10px">Masuk</button>
<div class="hint">Akun demo: admin / admin123 &middot; gudang / gudang123 &middot; manajer / manajer123</div></form></div></div></body></html>
